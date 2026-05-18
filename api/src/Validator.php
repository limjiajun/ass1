<?php
/**
 * Validator.php — Input validation utility
 */
class Validator {

    private array $errors = [];
    private array $data   = [];

    public function __construct(array $input) {
        $this->data = $input;
    }

    /** Field must be present and non-empty */
    public function required(string $field): static {
        if (!isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
            $this->errors[] = "Field '$field' is required.";
        }
        return $this;
    }

    /** Field must be a valid integer if present */
    public function integer(string $field): static {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_INT)) {
            $this->errors[] = "Field '$field' must be an integer.";
        }
        return $this;
    }

    /** Field must not exceed max length */
    public function maxLength(string $field, int $max): static {
        if (isset($this->data[$field]) && strlen((string)$this->data[$field]) > $max) {
            $this->errors[] = "Field '$field' must not exceed $max characters.";
        }
        return $this;
    }

    /** Field must be numeric (int or float) */
    public function numeric(string $field): static {
        if (isset($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[] = "Field '$field' must be numeric.";
        }
        return $this;
    }

    /** Strip tags and trim — returns sanitised value */
    public static function sanitise(string $value): string {
        return trim(strip_tags($value));
    }

    public function passes(): bool  { return empty($this->errors); }
    public function errors(): array { return $this->errors; }

    /** Return one sanitised field */
    public function get(string $field, mixed $default = null): mixed {
        if (!isset($this->data[$field])) return $default;
        $v = $this->data[$field];
        return is_string($v) ? self::sanitise($v) : $v;
    }
}
