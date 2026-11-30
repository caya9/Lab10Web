<?php
class Form
{
    private $fields = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attr: ["required" => true, "value" => nilai default]
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "attr" => $attr
        ];
    }

    public function setValues(array $values) { $this->values = $values; }
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function input($type, $name, $value, $req)
    {
        $v = ($type === "password") ? "" : ' value="' . $this->e($value) . '"';
        return '<input type="' . $type . '" name="' . $name . '"' . $v . $req . '>';
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $f) {
            $name = $this->e($f["name"]);
            $attr = $f["attr"];
            $val  = $this->values[$f["name"]] ?? ($attr["value"] ?? "");
            $req  = !empty($attr["required"]) ? " required" : "";

            echo '<tr><td><label>' . $this->e($f["label"]) . '</label></td><td>';

            switch ($f["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="5"' . $req . '>'
                        . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($f["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($f["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $checked = is_array($val) ? array_map('strval', $val) : [];
                    foreach ($f["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo $this->input("password", $name, "", $req);
                    break;

                case "date":
                    echo $this->input("date", $name, $val, $req);
                    break;

                default:
                    echo $this->input("text", $name, $val, $req);
            }

            if (isset($this->errors[$f["name"]])) {
                echo '<br><small class="error">' . $this->e($this->errors[$f["name"]]) . '</small>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}