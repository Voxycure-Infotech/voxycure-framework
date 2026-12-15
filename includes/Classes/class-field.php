<?php
declare(strict_types=1);

namespace Voxyframe\Core;

defined('ABSPATH') || exit;

/** Explicit array conversion keeps builders compatible with the legacy field API. */
final class Field
{
    private array $data;

    private function __construct(string $type, string $key)
    {
        foreach ([$type, $key] as $name) {
            if ('' === $name || sanitize_key($name) !== $name) {
                throw new \InvalidArgumentException('Invalid field type or key.');
            }
        }
        $this->data = ['field_key' => $key, 'type' => $type];
    }

    public static function make(string $type, string $key): self { return new self($type, $key); }
    public static function text(string $key): self { return self::make('text', $key); }
    public static function textarea(string $key): self { return self::make('textarea', $key); }
    public static function image(string $key): self { return self::make('image', $key); }
    public static function button(string $key): self { return self::make('link_button', $key); }
    public static function color(string $key): self { return self::make('color', $key); }
    public function label(string $label): self { return $this->with(['label' => $label]); }
    public function default($value): self { return $this->with(['default_value' => $value]); }
    public function tab(string $tab): self { return $this->with(['tab' => $tab]); }
    public function width(int $width): self { return $this->with(['width' => min(100, max(1, $width))]); }
    public function with(array $options): self
    {
        $copy = clone $this;
        unset($options['type'], $options['field_key']);
        $copy->data = array_replace($this->data, $options);
        return $copy;
    }
    public function build(): array { return $this->data; }
}
