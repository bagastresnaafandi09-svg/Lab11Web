<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Simpan")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $value = "")
    {
        $allowed = ["text", "email", "password", "date", "number", "textarea", "select", "radio", "checkbox"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $label = $this->e($field["label"]);
            $required = $field["required"] ? " required" : "";
            $value = $this->e($field["value"]);

            echo '<div class="form-group"><label>' . $label . '</label>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '"' . $required . '>' . $value . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($field["options"] as $v => $text) {
                        $selected = ((string)$v === (string)$field["value"]) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($text) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $text) {
                        echo '<label class="inline"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $required . '> ' . $this->e($text) . '</label>';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $text) {
                        echo '<label class="inline"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"> ' . $this->e($text) . '</label>';
                    }
                    break;

                default:
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name . '" value="' . $value . '"' . $required . '>';
            }

            echo '</div>';
        }

        echo '<button class="btn" type="submit">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
