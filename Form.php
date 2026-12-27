<?php
/**
 * Class Form - membangun form HTML secara dinamis.
 * Fakhri Afrian - 312410074 - Praktikum 10
 */
class Form
{
    private $fields = [];
    private $hidden = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    private const TYPES = ["text", "textarea", "select", "radio", "checkbox",
        "password", "date", "number", "email"];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $config = [])
    {
        if (!in_array($type, self::TYPES, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => $config["required"] ?? false,
            "minlength" => $config["minlength"] ?? 0,
            "default"  => $config["default"] ?? "",
        ];
    }

    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    /** Nilai isian sebelumnya, agar input tidak hilang saat validasi gagal. */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->hidden as $name => $value) {
            echo '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '">';
        }
        echo '<table class="tabel-form">';
        foreach ($this->fields as $field) {
            $key = $field["name"];
            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' *' : '') . '</label></td><td>';
            $this->renderField($field);
            if (isset($this->errors[$key])) {
                echo '<span class="pesan-error">' . $this->e($this->errors[$key]) . '</span>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td></td><td><button type="submit" class="btn">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }

    private function renderField(array $field)
    {
        $name  = $this->e($field["name"]);
        $value = $this->values[$field["name"]] ?? $field["default"];
        $req   = $field["required"] ? ' required' : '';

        switch ($field["type"]) {
            case "textarea":
                echo '<textarea name="' . $name . '" rows="4"' . $req . '>' . $this->e($value) . '</textarea>';
                break;

            case "select":
                echo '<select name="' . $name . '"' . $req . '>';
                foreach ($field["options"] as $v => $label) {
                    $sel = ((string) $v === (string) $value) ? ' selected' : '';
                    echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                }
                echo '</select>';
                break;

            case "radio":
                foreach ($field["options"] as $v => $label) {
                    $cek = ((string) $v === (string) $value) ? ' checked' : '';
                    echo '<label class="opsi"><input type="radio" name="' . $name . '" value="'
                        . $this->e($v) . '"' . $cek . $req . '> ' . $this->e($label) . '</label>';
                }
                break;

            case "checkbox":
                // Atribut required tidak dipasang: HTML akan mewajibkan SEMUA kotak dicentang.
                $terpilih = array_map('strval', (array) $value);
                foreach ($field["options"] as $v => $label) {
                    $cek = in_array((string) $v, $terpilih, true) ? ' checked' : '';
                    echo '<label class="opsi"><input type="checkbox" name="' . $name . '[]" value="'
                        . $this->e($v) . '"' . $cek . '> ' . $this->e($label) . '</label>';
                }
                break;

            case "password": // isian password tidak pernah dikembalikan ke halaman
                $min = $field["minlength"] ? ' minlength="' . (int) $field["minlength"] . '"' : '';
                echo '<input type="password" name="' . $name . '"' . $min . $req . '>';
                break;

            default: // text, date, number, email
                echo '<input type="' . $field["type"] . '" name="' . $name . '" value="'
                    . $this->e($value) . '"' . $req . '>';
        }
    }
}
