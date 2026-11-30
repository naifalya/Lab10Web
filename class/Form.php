<?php
class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;
    private bool $multipart;

    public function __construct(string $action = "", string $submit = "Submit Form", bool $multipart = false)
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->multipart = $multipart;
    }


    public function addField(string $name, string $label, string $type = "text", array $options = [], array $extra = []): void
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "email", "file", "hidden"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"    => $name,
            "label"   => $label,
            "type"    => $type,
            "options" => $options,
            "value"   => $extra["value"] ?? "",
            "required" => !empty($extra["required"]),
            "accept"  => $extra["accept"] ?? "",
            "error"   => $extra["error"] ?? "",
        ];
    }

    private string $rawHtml = "";
    public function addRaw(string $html): void
    {
        $this->rawHtml .= $html;
    }

    private function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm(): void
    {
        $enc = $this->multipart ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enc . '>';
        echo $this->rawHtml;
        echo '<table class="tabel-form">';

        foreach ($this->fields as $f) {
            $name  = $this->e($f["name"]);
            $value = $f["value"];
            $req   = $f["required"] ? ' required' : '';

            if ($f["type"] === "hidden") {
                echo '<input type="hidden" name="' . $name . '" value="' . $this->e($value) . '">';
                continue;
            }

            echo '<tr><td><label>' . $this->e($f["label"]) . '</label></td><td>';

            switch ($f["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>' . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($f["options"] as $v => $label) {
                        $sel = ((string) $v === (string) $value) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($f["options"] as $v => $label) {
                        $chk = ((string) $v === (string) $value) ? ' checked' : '';
                        echo '<label class="pilihan"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $dipilih = is_array($value) ? array_map('strval', $value) : [];
                    foreach ($f["options"] as $v => $label) {
                        $chk = in_array((string) $v, $dipilih, true) ? ' checked' : '';
                        echo '<label class="pilihan"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "file":
                    $acc = $f["accept"] !== "" ? ' accept="' . $this->e($f["accept"]) . '"' : '';
                    echo '<input type="file" name="' . $name . '"' . $acc . $req . '>';
                    break;

                default: // text, date, number, email
                    echo '<input type="' . $this->e($f["type"]) . '" name="' . $name . '" value="' . $this->e($value) . '"' . $req . '>';
            }

            if ($f["error"] !== "") {
                echo '<div class="pesan-error">' . $this->e($f["error"]) . '</div>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
