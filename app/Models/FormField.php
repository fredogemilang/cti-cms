<?php

namespace App\Models;

use App\Rules\CorporateEmail;
use App\Services\ContentSanitizerService;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Translation\PotentiallyTranslatedString;

class FormField extends Model
{
    use HasFactory, HasTranslations;

    /**
     * Strict allowlist of safe public form upload extensions (never allows .php, .html, .svg, .js, etc.).
     *
     * @var array<int, string>
     */
    public const SAFE_FORM_FILE_EXTENSIONS = [
        'pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'doc', 'docx', 'xls', 'xlsx', 'zip',
    ];

    /**
     * Strict allowlist of safe public form image extensions.
     *
     * @var array<int, string>
     */
    public const SAFE_FORM_IMAGE_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'gif', 'webp',
    ];

    /**
     * Fields that support per-locale translations.
     * Default locale values are stored in the primary columns.
     */
    protected array $translatable = ['label', 'placeholder', 'help_text'];

    protected $fillable = [
        'form_id',
        'label',
        'field_id',
        'type',
        'options',
        'validation',
        'order',
        'is_required',
        'placeholder',
        'help_text',
        'default_value',
        'conditional_logic',
        'column_width',
        'step_index',
        'advanced_settings',
        'css_class',
        'is_hidden',
        'translations',
    ];

    protected $casts = [
        'options' => 'array',
        'validation' => 'array',
        'conditional_logic' => 'array',
        'advanced_settings' => 'array',
        'translations' => 'array',
        'is_required' => 'boolean',
        'is_hidden' => 'boolean',
    ];

    /**
     * Store validation config as raw JSON — the array cast decodes on read.
     * Accepts an array (API) or an already-encoded JSON string (Form Studio
     * serializes via JSON.stringify before POST); both would otherwise be
     * double-encoded by the automatic array cast on write.
     */
    public function setValidationAttribute(mixed $value): void
    {
        $this->attributes['validation'] = $value === null
            ? null
            : (is_string($value) ? $value : json_encode($value));
    }

    /**
     * Get the localized label. Falls back to the English column value.
     */
    public function localizedLabel(): string
    {
        return $this->getTranslation('label') ?? $this->getRawOriginal('label') ?? '';
    }

    /**
     * Get the localized placeholder. Falls back to the English column value.
     */
    public function localizedPlaceholder(): ?string
    {
        return $this->getTranslation('placeholder') ?? $this->getRawOriginal('placeholder');
    }

    /**
     * Get the localized help text. Falls back to the English column value.
     */
    public function localizedHelpText(): ?string
    {
        return $this->getTranslation('help_text') ?? $this->getRawOriginal('help_text');
    }

    /**
     * Get all available field types — built-in merged with theme custom types.
     * Theme custom types are only available when the theme that defines them is active.
     */
    public static function getAvailableFieldTypes(): array
    {
        $builtIn = self::FIELD_TYPES;

        $custom = app()->bound('theme_custom_field_types')
            ? app('theme_custom_field_types')
            : [];

        $merged = $builtIn;
        foreach ($custom as $ct) {
            $type = $ct['type'];
            $merged[$type] = [
                'label' => $ct['label'],
                'icon' => $ct['icon'] ?? 'extension',
                'category' => $ct['category'] ?? 'custom',
                'theme_custom' => true,
            ];
        }

        return $merged;
    }

    /**
     * All available field types with their metadata.
     */
    public const FIELD_TYPES = [
        // Basic Fields
        'text' => ['label' => 'Text', 'icon' => 'title', 'category' => 'basic'],
        'email' => ['label' => 'Email', 'icon' => 'mail', 'category' => 'basic'],
        'tel' => ['label' => 'Phone', 'icon' => 'call', 'category' => 'basic'],
        'textarea' => ['label' => 'Long Text', 'icon' => 'notes', 'category' => 'basic'],
        'number' => ['label' => 'Number', 'icon' => 'numbers', 'category' => 'basic'],
        'date' => ['label' => 'Date', 'icon' => 'calendar_today', 'category' => 'basic'],
        'select' => ['label' => 'Dropdown', 'icon' => 'arrow_drop_down_circle', 'category' => 'basic'],
        'radio' => ['label' => 'Radio Buttons', 'icon' => 'radio_button_checked', 'category' => 'basic'],
        'checkbox' => ['label' => 'Checkboxes', 'icon' => 'check_box', 'category' => 'basic'],
        'file' => ['label' => 'File Upload', 'icon' => 'upload_file', 'category' => 'basic'],

        // Advanced Fields
        'name' => ['label' => 'Name (First/Last)', 'icon' => 'person', 'category' => 'advanced'],
        'address' => ['label' => 'Address', 'icon' => 'location_on', 'category' => 'advanced'],
        'url' => ['label' => 'Website URL', 'icon' => 'link', 'category' => 'advanced'],
        'password' => ['label' => 'Password', 'icon' => 'lock', 'category' => 'advanced'],
        'hidden' => ['label' => 'Hidden Field', 'icon' => 'visibility_off', 'category' => 'advanced'],
        'time' => ['label' => 'Time Picker', 'icon' => 'schedule', 'category' => 'advanced'],
        'datetime' => ['label' => 'Date & Time', 'icon' => 'event', 'category' => 'advanced'],
        'color' => ['label' => 'Color Picker', 'icon' => 'palette', 'category' => 'advanced'],
        'range' => ['label' => 'Range Slider', 'icon' => 'tune', 'category' => 'advanced'],
        'rating' => ['label' => 'Star Rating', 'icon' => 'star', 'category' => 'advanced'],
        'signature' => ['label' => 'Signature', 'icon' => 'draw', 'category' => 'advanced'],
        'image' => ['label' => 'Image Upload', 'icon' => 'image', 'category' => 'advanced'],
        'mask' => ['label' => 'Mask Input', 'icon' => 'pin', 'category' => 'advanced'],

        // Layout Fields
        'section' => ['label' => 'Section Break', 'icon' => 'horizontal_rule', 'category' => 'layout'],
        'html' => ['label' => 'Custom HTML', 'icon' => 'code', 'category' => 'layout'],
        'divider' => ['label' => 'Divider', 'icon' => 'remove', 'category' => 'layout'],

        // Special Fields
        'gdpr' => ['label' => 'GDPR Consent', 'icon' => 'gpp_good', 'category' => 'special'],
        'terms' => ['label' => 'Terms & Conditions', 'icon' => 'description', 'category' => 'special'],
        'nps' => ['label' => 'Net Promoter Score', 'icon' => 'speed', 'category' => 'special'],
        'repeater' => ['label' => 'Repeater', 'icon' => 'repeat', 'category' => 'special'],
    ];

    /**
     * Get the form that owns the field.
     */
    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    /**
     * Render the field HTML.
     */
    public function renderField()
    {
        // Layout fields don't need wrapping
        if (in_array($this->type, ['section', 'divider', 'html'])) {
            return $this->renderLayoutField();
        }

        $widthClass = $this->getWidthClass();
        $fieldId = e((string) $this->field_id);
        $html = "<div class=\"form-group mb-3 {$widthClass}\">";

        // Most fields need a label (except hidden, gdpr, terms)
        if (! in_array($this->type, ['hidden', 'gdpr', 'terms'])) {
            $html .= "<label for=\"{$fieldId}\" class=\"form-label\">";
            $html .= e((string) $this->label);
            if ($this->is_required) {
                $html .= ' <span class="text-danger">*</span>';
            }
            $html .= '</label>';
        }

        switch ($this->type) {
            // Basic fields
            case 'textarea':
                $html .= $this->renderTextarea();
                break;
            case 'select':
                $html .= $this->renderSelect();
                break;
            case 'radio':
                $html .= $this->renderRadio();
                break;
            case 'checkbox':
                $html .= $this->renderCheckbox();
                break;
            case 'file':
            case 'image':
                $html .= $this->renderFile();
                break;

                // Advanced fields
            case 'name':
                $html .= $this->renderNameField();
                break;
            case 'address':
                $html .= $this->renderAddressField();
                break;
            case 'rating':
                $html .= $this->renderRating();
                break;
            case 'range':
                $html .= $this->renderRange();
                break;
            case 'color':
                $html .= $this->renderColor();
                break;
            case 'signature':
                $html .= $this->renderSignature();
                break;
            case 'nps':
                $html .= $this->renderNps();
                break;
            case 'hidden':
                $html .= $this->renderHidden();
                break;

                // Special fields
            case 'gdpr':
            case 'terms':
                $html .= $this->renderConsent();
                break;

                // Standard input types
            default:
                $html .= $this->renderInput();
        }

        if ($this->help_text && $this->type !== 'hidden') {
            $cleanHelpText = app(ContentSanitizerService::class)->sanitize((string) $this->help_text);
            $html .= "<small class=\"form-text text-muted\">{$cleanHelpText}</small>";
        }

        $html .= '</div>';

        return $html;
    }

    /**
     * Get CSS class for column width.
     */
    protected function getWidthClass()
    {
        return match ($this->column_width) {
            'half' => 'col-md-6',
            'third' => 'col-md-4',
            'quarter' => 'col-md-3',
            default => 'col-12',
        };
    }

    /**
     * Render input field.
     */
    protected function renderInput()
    {
        $type = e((string) $this->type);
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';
        $placeholder = ($this->placeholder !== null && $this->placeholder !== '')
            ? 'placeholder="'.e((string) $this->placeholder).'"'
            : '';
        $defaultVal = is_array($this->default_value) ? '' : (string) ($this->default_value ?? '');
        $value = $defaultVal !== '' ? 'value="'.e($defaultVal).'"' : '';

        return "<input type=\"{$type}\" name=\"{$fieldId}\" id=\"{$fieldId}\" class=\"form-control\" {$placeholder} {$value} {$required}>";
    }

    /**
     * Render textarea field.
     */
    protected function renderTextarea()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';
        $placeholder = ($this->placeholder !== null && $this->placeholder !== '')
            ? 'placeholder="'.e((string) $this->placeholder).'"'
            : '';
        $defaultVal = e(is_array($this->default_value) ? '' : (string) ($this->default_value ?? ''));

        return "<textarea name=\"{$fieldId}\" id=\"{$fieldId}\" class=\"form-control\" rows=\"4\" {$placeholder} {$required}>{$defaultVal}</textarea>";
    }

    /**
     * Render select field.
     */
    protected function renderSelect()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';
        $html = "<select name=\"{$fieldId}\" id=\"{$fieldId}\" class=\"form-select\" {$required}>";

        if ($this->placeholder) {
            $html .= '<option value="">'.e((string) $this->placeholder).'</option>';
        }

        if (is_array($this->options)) {
            foreach ($this->options as $option) {
                $optValRaw = (string) ($option['value'] ?? '');
                $optLabelRaw = (string) ($option['label'] ?? '');
                $selected = ($this->default_value == $optValRaw) ? 'selected' : '';
                $html .= '<option value="'.e($optValRaw)."\" {$selected}>".e($optLabelRaw).'</option>';
            }
        }

        $html .= '</select>';

        return $html;
    }

    /**
     * Render radio buttons.
     */
    protected function renderRadio()
    {
        $fieldId = e((string) $this->field_id);
        $html = '<div>';
        if (is_array($this->options)) {
            foreach ($this->options as $index => $option) {
                $idx = (int) $index;
                $optValRaw = (string) ($option['value'] ?? '');
                $optLabelRaw = (string) ($option['label'] ?? '');
                $checked = ($this->default_value == $optValRaw) ? 'checked' : '';
                $required = $this->is_required ? 'required' : '';
                $html .= '<div class="form-check">';
                $html .= "<input type=\"radio\" name=\"{$fieldId}\" id=\"{$fieldId}_{$idx}\" value=\"".e($optValRaw)."\" class=\"form-check-input\" {$checked} {$required}>";
                $html .= "<label class=\"form-check-label\" for=\"{$fieldId}_{$idx}\">".e($optLabelRaw).'</label>';
                $html .= '</div>';
            }
        }
        $html .= '</div>';

        return $html;
    }

    /**
     * Render checkboxes.
     */
    protected function renderCheckbox()
    {
        $fieldId = e((string) $this->field_id);
        $html = '<div>';
        if (is_array($this->options)) {
            foreach ($this->options as $index => $option) {
                $idx = (int) $index;
                $optValRaw = (string) ($option['value'] ?? '');
                $optLabelRaw = (string) ($option['label'] ?? '');
                $defaultValues = is_array($this->default_value) ? $this->default_value : [];
                $checked = in_array($optValRaw, $defaultValues) ? 'checked' : '';
                $html .= '<div class="form-check">';
                $html .= "<input type=\"checkbox\" name=\"{$fieldId}[]\" id=\"{$fieldId}_{$idx}\" value=\"".e($optValRaw)."\" class=\"form-check-input\" {$checked}>";
                $html .= "<label class=\"form-check-label\" for=\"{$fieldId}_{$idx}\">".e($optLabelRaw).'</label>';
                $html .= '</div>';
            }
        }
        $html .= '</div>';

        return $html;
    }

    /**
     * Resolve safe allowed upload extensions for this field, intersected with global & form allowlists.
     *
     * @return array<int, string>
     */
    public function getAllowedUploadExtensions(): array
    {
        $safeBase = $this->type === 'image'
            ? self::SAFE_FORM_IMAGE_EXTENSIONS
            : self::SAFE_FORM_FILE_EXTENSIONS;

        $globalAllowed = array_map('strtolower', (array) config('media.allowed_extensions', $safeBase));
        $allowedPool = array_values(array_intersect($safeBase, $globalAllowed));

        $configuredRaw = $this->advanced_settings['allowed_file_types'] ?? null;
        if (! empty($configuredRaw) && is_string($configuredRaw)) {
            $parsed = array_filter(array_map(
                fn (string $ext) => strtolower(ltrim(trim($ext), '.')),
                explode(',', $configuredRaw)
            ));

            return array_values(array_intersect($parsed, $allowedPool));
        }

        return $allowedPool;
    }

    /**
     * Render file input.
     */
    protected function renderFile()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';

        $allowedExts = $this->getAllowedUploadExtensions();
        $acceptList = ! empty($allowedExts)
            ? implode(',', array_map(fn (string $ext) => '.'.$ext, $allowedExts))
            : ($this->type === 'image' ? '.jpg,.jpeg,.png,.gif,.webp' : '');
        $accept = $acceptList !== '' ? 'accept="'.e($acceptList).'"' : '';

        // Handle multiple files
        $multiple = ! empty($this->advanced_settings['max_files']) && (int) $this->advanced_settings['max_files'] > 1 ? 'multiple' : '';
        $name = $multiple ? "{$fieldId}[]" : $fieldId;

        return "<input type=\"file\" name=\"{$name}\" id=\"{$fieldId}\" class=\"form-control\" {$accept} {$multiple} {$required}>";
    }

    /**
     * Render star rating field.
     */
    protected function renderRating()
    {
        $fieldId = e((string) $this->field_id);
        $maxRating = max(1, min(10, (int) ($this->advanced_settings['max_rating'] ?? 5)));
        $required = $this->is_required ? 'required' : '';
        $defaultValRaw = is_array($this->default_value) ? '' : (string) ($this->default_value ?? '');
        $defaultVal = e($defaultValRaw);
        $jsFieldId = json_encode((string) $this->field_id, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

        $html = '<div class="rating-field" data-field="'.$fieldId.'">';
        $html .= "<input type=\"hidden\" name=\"{$fieldId}\" id=\"{$fieldId}\" value=\"{$defaultVal}\" {$required}>";
        $html .= '<div class="rating-stars d-flex gap-1">';

        for ($i = 1; $i <= $maxRating; $i++) {
            $active = ((float) $defaultValRaw >= $i) ? 'active text-warning' : 'text-muted';
            $html .= "<span class=\"rating-star {$active}\" data-value=\"{$i}\" style=\"cursor:pointer;font-size:1.5rem;\">★</span>";
        }

        $html .= '</div></div>';
        $html .= '<script>
            (function() {
                const fieldId = '.$jsFieldId.';
                const selector = window.CSS && CSS.escape
                    ? \'.rating-field[data-field="\' + CSS.escape(fieldId) + \'"] .rating-star\'
                    : ".rating-star";
                document.querySelectorAll(selector).forEach(star => {
                    star.addEventListener("click", function() {
                        const value = Number(this.dataset.value || 0);
                        const input = document.getElementById(fieldId);
                        if (input) input.value = String(value);
                        this.parentElement.querySelectorAll(".rating-star").forEach((s, i) => {
                            s.classList.toggle("active", i < value);
                            s.classList.toggle("text-warning", i < value);
                            s.classList.toggle("text-muted", i >= value);
                        });
                    });
                });
            })();
        </script>';

        return $html;
    }

    /**
     * Render range slider field.
     */
    protected function renderRange()
    {
        $fieldId = e((string) $this->field_id);
        $min = is_numeric($this->advanced_settings['min'] ?? null) ? (string) $this->advanced_settings['min'] : '0';
        $max = is_numeric($this->advanced_settings['max'] ?? null) ? (string) $this->advanced_settings['max'] : '100';
        $step = is_numeric($this->advanced_settings['step'] ?? null) ? (string) $this->advanced_settings['step'] : '1';
        $rawVal = ($this->default_value !== null && ! is_array($this->default_value) && $this->default_value !== '')
            ? (string) $this->default_value
            : $min;

        $eMin = e($min);
        $eMax = e($max);
        $eStep = e($step);
        $eValue = e($rawVal);
        $jsValueIdAttr = e((string) json_encode((string) $this->field_id.'_value', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));

        $html = '<div class="range-field">';
        $html .= "<input type=\"range\" name=\"{$fieldId}\" id=\"{$fieldId}\" class=\"form-range\" min=\"{$eMin}\" max=\"{$eMax}\" step=\"{$eStep}\" value=\"{$eValue}\" oninput=\"document.getElementById({$jsValueIdAttr}).textContent = this.value\">";
        $html .= "<div class=\"d-flex justify-content-between\"><span>{$eMin}</span><span id=\"{$fieldId}_value\">{$eValue}</span><span>{$eMax}</span></div>";
        $html .= '</div>';

        return $html;
    }

    /**
     * Render color picker field.
     */
    protected function renderColor()
    {
        $fieldId = e((string) $this->field_id);
        $rawColor = (is_string($this->default_value) && preg_match('/^#[0-9A-Fa-f]{6}$/', $this->default_value))
            ? $this->default_value
            : '#000000';
        $value = e($rawColor);

        return "<input type=\"color\" name=\"{$fieldId}\" id=\"{$fieldId}\" class=\"form-control form-control-color\" value=\"{$value}\" style=\"width:100%;height:40px;\">";
    }

    /**
     * Render signature field.
     */
    protected function renderSignature()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';
        $jsFieldId = (string) json_encode((string) $this->field_id, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        $jsCanvasId = (string) json_encode((string) $this->field_id.'_canvas', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        $attrJsFieldId = e($jsFieldId);

        $html = '<div class="signature-field">';
        $html .= "<canvas id=\"{$fieldId}_canvas\" width=\"400\" height=\"150\" style=\"border:1px solid #ccc;border-radius:4px;background:#fff;cursor:crosshair;\"></canvas>";
        $html .= "<input type=\"hidden\" name=\"{$fieldId}\" id=\"{$fieldId}\" {$required}>";
        $html .= '<div class="mt-2"><button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSignature('.$attrJsFieldId.')">Clear</button></div>';
        $html .= '</div>';
        $html .= '<script>
            (function() {
                const canvas = document.getElementById('.$jsCanvasId.');
                if (!canvas) return;
                const ctx = canvas.getContext("2d");
                let drawing = false;
                canvas.addEventListener("mousedown", () => drawing = true);
                canvas.addEventListener("mouseup", () => { drawing = false; ctx.beginPath(); saveSignature(); });
                canvas.addEventListener("mousemove", draw);
                function draw(e) {
                    if (!drawing) return;
                    const rect = canvas.getBoundingClientRect();
                    ctx.lineWidth = 2;
                    ctx.lineCap = "round";
                    ctx.strokeStyle = "#000";
                    ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
                    ctx.stroke();
                    ctx.beginPath();
                    ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
                }
                function saveSignature() {
                    const input = document.getElementById('.$jsFieldId.');
                    if (input) input.value = canvas.toDataURL();
                }
                window.clearSignature = function(id) {
                    const targetCanvas = document.getElementById(id + "_canvas");
                    if (targetCanvas) {
                        targetCanvas.getContext("2d").clearRect(0, 0, targetCanvas.width, targetCanvas.height);
                    }
                    const input = document.getElementById(id);
                    if (input) input.value = "";
                };
            })();
        </script>';

        return $html;
    }

    /**
     * Render NPS (Net Promoter Score) field.
     */
    protected function renderNps()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';
        $jsFieldId = (string) json_encode((string) $this->field_id, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        $attrJsFieldId = e($jsFieldId);

        $html = "<div class=\"nps-field\" id=\"{$fieldId}_container\">";
        $html .= "<input type=\"hidden\" name=\"{$fieldId}\" id=\"{$fieldId}\" {$required}>";
        $html .= '<div class="d-flex justify-content-between mb-1">';

        for ($i = 0; $i <= 10; $i++) {
            $color = $i <= 6 ? 'danger' : ($i <= 8 ? 'warning' : 'success');
            $html .= "<button type=\"button\" class=\"btn btn-outline-{$color} btn-sm nps-btn\" data-value=\"{$i}\" style=\"min-width:36px;\" onclick=\"selectNps(this, {$attrJsFieldId}, {$i})\">{$i}</button>";
        }

        $html .= '</div>';
        $html .= '<div class="d-flex justify-content-between"><small class="text-muted">Not likely</small><small class="text-muted">Very likely</small></div>';
        $html .= '</div>';
        $html .= '<script>
            window.selectNps = function(btnEl, id, value) {
                const input = document.getElementById(id);
                if (input) input.value = value;
                const container = document.getElementById(id + "_container");
                if (container) {
                    container.querySelectorAll(".nps-btn").forEach(btn => btn.classList.remove("active"));
                }
                if (btnEl) btnEl.classList.add("active");
            };
        </script>';

        return $html;
    }

    /**
     * Render name field (first name / last name).
     */
    protected function renderNameField()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';

        $html = '<div class="row g-2">';
        $html .= '<div class="col-md-6">';
        $html .= "<input type=\"text\" name=\"{$fieldId}[first_name]\" id=\"{$fieldId}_first\" class=\"form-control\" placeholder=\"First Name\" {$required}>";
        $html .= '</div>';
        $html .= '<div class="col-md-6">';
        $html .= "<input type=\"text\" name=\"{$fieldId}[last_name]\" id=\"{$fieldId}_last\" class=\"form-control\" placeholder=\"Last Name\" {$required}>";
        $html .= '</div></div>';

        return $html;
    }

    /**
     * Render address field (multiple lines).
     */
    protected function renderAddressField()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';

        $html = '<div class="address-field space-y-2">';
        $html .= "<input type=\"text\" name=\"{$fieldId}[street]\" class=\"form-control mb-2\" placeholder=\"Street Address\" {$required}>";
        $html .= '<div class="row g-2">';
        $html .= "<div class=\"col-md-6\"><input type=\"text\" name=\"{$fieldId}[city]\" class=\"form-control\" placeholder=\"City\" {$required}></div>";
        $html .= "<div class=\"col-md-3\"><input type=\"text\" name=\"{$fieldId}[state]\" class=\"form-control\" placeholder=\"State\"></div>";
        $html .= "<div class=\"col-md-3\"><input type=\"text\" name=\"{$fieldId}[zip]\" class=\"form-control\" placeholder=\"ZIP\"></div>";
        $html .= '</div></div>';

        return $html;
    }

    /**
     * Render consent checkbox (GDPR/Terms).
     */
    protected function renderConsent()
    {
        $fieldId = e((string) $this->field_id);
        $required = $this->is_required ? 'required' : '';
        $rawText = $this->type === 'gdpr'
            ? ($this->advanced_settings['consent_text'] ?? $this->advanced_settings['privacy_content'] ?? 'I consent to having my data processed.')
            : ($this->advanced_settings['terms_text'] ?? 'I agree to the Terms & Conditions.');
        $text = app(ContentSanitizerService::class)->sanitize((string) $rawText);

        $html = '<div class="form-check d-flex align-items-start gap-2.5 my-2">';
        $html .= "<input type=\"checkbox\" name=\"{$fieldId}\" id=\"{$fieldId}\" value=\"1\" class=\"form-check-input mt-1 shrink-0\" {$required}>";
        $html .= "<label class=\"form-check-label text-sm leading-relaxed text-zinc-600 dark:text-zinc-300 cursor-pointer\" for=\"{$fieldId}\">{$text}</label>";
        $html .= '</div>';

        return $html;
    }

    /**
     * Render hidden field.
     */
    protected function renderHidden()
    {
        $fieldId = e((string) $this->field_id);
        $value = e(is_array($this->default_value) ? '' : (string) ($this->default_value ?? ''));

        return "<input type=\"hidden\" name=\"{$fieldId}\" id=\"{$fieldId}\" value=\"{$value}\">";
    }

    /**
     * Render layout fields (section, divider, HTML).
     */
    protected function renderLayoutField()
    {
        switch ($this->type) {
            case 'section':
                $html = '<div class="section-break my-4 border-top pt-4">';
                $html .= '<h4>'.e((string) $this->label).'</h4>';
                if ($this->help_text) {
                    $cleanHelp = app(ContentSanitizerService::class)->sanitize((string) $this->help_text);
                    $html .= "<p class=\"text-muted\">{$cleanHelp}</p>";
                }
                $html .= '</div>';

                return $html;

            case 'divider':
                return '<hr class="my-4">';

            case 'html':
                $cleanHtml = app(ContentSanitizerService::class)->sanitize((string) ($this->advanced_settings['html_content'] ?? ''));

                return '<div class="custom-html-content">'.$cleanHtml.'</div>';

            default:
                return '';
        }
    }

    /**
     * Validate field value.
     */
    public function validateValue($value)
    {
        // Layout fields don't need validation
        if (in_array($this->type, ['section', 'divider', 'html'])) {
            return true;
        }

        // Required validation - handle different value types
        if ($this->is_required) {
            $isEmpty = $this->isValueEmpty($value);
            if ($isEmpty) {
                return "{$this->label} is required.";
            }
        }

        // Type-specific validation
        if (! $this->isValueEmpty($value)) {
            switch ($this->type) {
                case 'email':
                    if (! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        return "{$this->label} must be a valid email address.";
                    }
                    break;

                case 'number':
                    if (! is_numeric($value)) {
                        return "{$this->label} must be a number.";
                    }
                    break;

                case 'tel':
                    if (! preg_match('/^[0-9\-\+\(\)\s]+$/', $value)) {
                        return "{$this->label} must be a valid phone number.";
                    }
                    break;

                case 'url':
                    $urlToTest = preg_match('~^https?://~i', $value) ? $value : 'https://'.$value;
                    $host = parse_url($urlToTest, PHP_URL_HOST);
                    if (! filter_var($urlToTest, FILTER_VALIDATE_URL) || ! $host || ! str_contains($host, '.')) {
                        return "{$this->label} must be a valid URL.";
                    }
                    break;

                case 'rating':
                    $maxRating = $this->advanced_settings['max_rating'] ?? 5;
                    if (! is_numeric($value) || $value < 1 || $value > $maxRating) {
                        return "{$this->label} must be between 1 and {$maxRating}.";
                    }
                    break;

                case 'range':
                    $min = $this->advanced_settings['min'] ?? 0;
                    $max = $this->advanced_settings['max'] ?? 100;
                    if (! is_numeric($value) || $value < $min || $value > $max) {
                        return "{$this->label} must be between {$min} and {$max}.";
                    }
                    break;

                case 'nps':
                    if (! is_numeric($value) || $value < 0 || $value > 10) {
                        return "{$this->label} must be between 0 and 10.";
                    }
                    break;

                case 'color':
                    if (! preg_match('/^#[0-9A-Fa-f]{6}$/', $value)) {
                        return "{$this->label} must be a valid hex color code.";
                    }
                    break;

                case 'date':
                    if (! strtotime($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        return "{$this->label} must be a valid date.";
                    }
                    break;

                case 'time':
                    if (! preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $value)) {
                        return "{$this->label} must be a valid time.";
                    }
                    break;

                case 'datetime':
                    if (! strtotime($value)) {
                        return "{$this->label} must be a valid date and time.";
                    }
                    break;

                case 'name':
                    if (! is_array($value) || empty($value['first_name'])) {
                        return "{$this->label} first name is required.";
                    }
                    break;

                case 'address':
                    if (! is_array($value) || empty($value['street']) || empty($value['city'])) {
                        return "{$this->label} street and city are required.";
                    }
                    break;

                case 'gdpr':
                case 'terms':
                    if ($this->is_required && empty($value)) {
                        return "You must accept the {$this->label}.";
                    }
                    break;

                case 'file':
                case 'image':
                    $allowedExts = $this->getAllowedUploadExtensions();
                    if (empty($allowedExts)) {
                        return "{$this->label} does not allow any valid file types.";
                    }

                    $maxKb = (int) config('media.max_file_size', 10240);
                    $items = is_array($value) ? $value : [$value];

                    $maxFiles = (int) ($this->advanced_settings['max_files'] ?? 0);
                    if ($maxFiles > 0 && count($items) > $maxFiles) {
                        return "{$this->label} allows at most {$maxFiles} file(s).";
                    }

                    $allowedList = implode(',', $allowedExts);

                    foreach ($items as $item) {
                        if ($item instanceof UploadedFile) {
                            if (! $item->isValid()) {
                                return "{$this->label} upload failed.";
                            }

                            $originalName = $item->getClientOriginalName();
                            $ext = strtolower(trim((string) ($item->getClientOriginalExtension() ?: pathinfo($originalName, PATHINFO_EXTENSION))));

                            if (
                                $ext === '' ||
                                ! in_array($ext, $allowedExts, true) ||
                                preg_match('/\.(php\d*|phtml|phar|html?|xhtml|shtml|js|mjs|cgi|pl|py|sh|asp|aspx|jsp|htaccess|user\.ini)\./i', $originalName)
                            ) {
                                return "{$this->label} must be a file of type: ".implode(', ', $allowedExts).'.';
                            }

                            $validator = Validator::make(
                                ['file' => $item],
                                [
                                    'file' => [
                                        'required',
                                        'file',
                                        'max:'.$maxKb,
                                        'mimes:'.$allowedList,
                                        'extensions:'.$allowedList,
                                    ],
                                ]
                            );

                            if ($validator->fails()) {
                                return $validator->errors()->first('file');
                            }
                        } elseif (is_string($item)) {
                            $ext = strtolower((string) pathinfo($item, PATHINFO_EXTENSION));
                            if (
                                $ext === '' ||
                                ! in_array($ext, $allowedExts, true) ||
                                preg_match('/\.(php\d*|phtml|phar|html?|xhtml|shtml|js|mjs|htaccess)\./i', basename($item))
                            ) {
                                return "{$this->label} must be a file of type: ".implode(', ', $allowedExts).'.';
                            }
                        } else {
                            return "{$this->label} must be a valid uploaded file.";
                        }
                    }
                    break;
            }

            // Custom validation rules
            if ($this->validation && is_string($value)) {
                if (isset($this->validation['min']) && strlen($value) < $this->validation['min']) {
                    return "{$this->label} must be at least {$this->validation['min']} characters.";
                }
                if (isset($this->validation['max']) && strlen($value) > $this->validation['max']) {
                    return "{$this->label} must not exceed {$this->validation['max']} characters.";
                }
                if (isset($this->validation['pattern']) && ! preg_match($this->validation['pattern'], $value)) {
                    return "{$this->label} format is invalid.";
                }
            }

            // Named rule classes (App\Rules\*) — reusable across the form
            // builder, CPT, and plugins. Configure via `validation.rule` in
            // Form Studio JSON; optional `validation.rule_message` overrides
            // the rule's default message (e.g. translated text).
            if (is_string($value) && ($this->validation['rule'] ?? null) === 'corporate_email') {
                $failed = null;
                (new CorporateEmail(null, $this->validation['rule_message'] ?? null))
                    ->validate($this->field_id, $value, function (string $message) use (&$failed): PotentiallyTranslatedString {
                        $failed = $message;

                        return new PotentiallyTranslatedString($message, app('translator'));
                    });

                if ($failed !== null) {
                    return $failed;
                }
            }
        }

        return true;
    }

    /**
     * Check if a value is empty (handles arrays and strings).
     */
    public function isValueEmpty($value): bool
    {
        if (is_array($value)) {
            // For arrays, check if all values are empty
            return empty(array_filter($value, fn ($v) => ! empty($v)));
        }

        return empty($value) && $value !== '0' && $value !== 0;
    }
}
