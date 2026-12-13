<?php

namespace App\Support;

use App\Models\Zona;

/**
 * Temas del portal cautivo.
 *
 * Cada tema es una paleta de 4 colores (fondo de la página, tarjeta, color principal y texto);
 * el resto de los colores del portal (bordes, campos, texto suave, botón al pasar el dedo…)
 * se calculan a partir de ellos. "clasico" y "evento" conservan además su CSS propio.
 * "personalizado" usa los 4 colores que elige el cliente, guardados en zonas.portal_colores.
 */
class TemasPortal
{
    public const PERSONALIZADO = 'personalizado';

    /** Contraste mínimo del texto sobre la tarjeta (WCAG AA para texto normal). */
    public const CONTRASTE_MINIMO = 4.5;

    public const TEMAS = [
        'clasico' => ['nombre' => 'Clásico', 'descripcion' => 'Naranja sobre fondo claro. Para el día a día de los clientes.',
            'colores' => ['fondo' => '#f9fafb', 'tarjeta' => '#ffffff', 'primario' => '#ff5e2c', 'texto' => '#1f2937']],
        'evento' => ['nombre' => 'Evento', 'descripcion' => 'Azul marino y dorado, con marca del evento opcional.',
            'colores' => ['fondo' => '#071229', 'tarjeta' => '#0f2148', 'primario' => '#f5b82e', 'texto' => '#ffffff']],
        'bosque' => ['nombre' => 'Bosque', 'descripcion' => 'Verde sobre claro. Parques, restaurantes y hoteles.',
            'colores' => ['fondo' => '#eef6f0', 'tarjeta' => '#ffffff', 'primario' => '#15803d', 'texto' => '#14281d']],
        'oceano' => ['nombre' => 'Océano', 'descripcion' => 'Azul sobre claro. Oficinas, escuelas y hospitales.',
            'colores' => ['fondo' => '#eef4ff', 'tarjeta' => '#ffffff', 'primario' => '#1d4ed8', 'texto' => '#0f1e3d']],
        'uva' => ['nombre' => 'Uva', 'descripcion' => 'Morado sobre claro. Bares, plazas y tiendas.',
            'colores' => ['fondo' => '#f7f2fd', 'tarjeta' => '#ffffff', 'primario' => '#7e22ce', 'texto' => '#2b1048']],
        'noche' => ['nombre' => 'Noche', 'descripcion' => 'Fondo oscuro con cian. Lugares de noche y gaming.',
            'colores' => ['fondo' => '#070b14', 'tarjeta' => '#111827', 'primario' => '#22d3ee', 'texto' => '#f1f5f9']],
        'carbon' => ['nombre' => 'Carbón', 'descripcion' => 'Blanco y negro, sobrio. Deja que luzca la publicidad.',
            'colores' => ['fondo' => '#f4f4f5', 'tarjeta' => '#ffffff', 'primario' => '#18181b', 'texto' => '#18181b']],
        self::PERSONALIZADO => ['nombre' => 'Personalizado', 'descripcion' => 'Tú eliges los colores de tu marca.',
            'colores' => ['fondo' => '#f9fafb', 'tarjeta' => '#ffffff', 'primario' => '#ff5e2c', 'texto' => '#1f2937']],
    ];

    /** Nombres de los 4 colores editables, en el orden en que se muestran. */
    public const COLORES = ['primario' => 'Color principal', 'fondo' => 'Fondo de la página', 'tarjeta' => 'Fondo del formulario', 'texto' => 'Texto'];

    public static function claves(): array
    {
        return array_keys(self::TEMAS);
    }

    /** Paleta de 4 colores de un tema; para "personalizado" usa los colores guardados. */
    public static function paleta(?string $tema, ?array $colores = null): array
    {
        $base = (self::TEMAS[$tema] ?? self::TEMAS['clasico'])['colores'];

        if ($tema !== self::PERSONALIZADO) {
            return $base;
        }

        foreach ($base as $clave => $valor) {
            $color = strtolower((string) ($colores[$clave] ?? ''));
            if (self::esHex($color)) {
                $base[$clave] = $color;
            }
        }

        return $base;
    }

    public static function paletaDe(Zona $zona): array
    {
        return self::paleta($zona->portal_tema, $zona->portal_colores);
    }

    /** Clase del <body> del portal: los temas nuevos comparten las reglas de .tema-dinamico. */
    public static function claseBody(Zona $zona): string
    {
        return match ($zona->portal_tema) {
            'evento' => 'tema-evento',
            'clasico', null, '' => 'tema-clasico',
            default => isset(self::TEMAS[$zona->portal_tema]) ? 'tema-dinamico' : 'tema-clasico',
        };
    }

    /**
     * Variables CSS derivadas de la paleta.
     *
     * @return array<string, string>
     */
    public static function variables(array $p): array
    {
        $sobrePrimario = self::textoSobre($p['primario']);

        return [
            '--color-background' => $p['fondo'],
            '--color-primary' => $p['primario'],
            '--color-primary-light' => self::rgba($p['primario'], .12),
            '--color-secondary' => self::mezclar($p['primario'], $p['tarjeta'], .25),
            '--color-secondary-light' => self::rgba($p['primario'], .10),
            '--color-secondary-dark' => self::mezclar($p['primario'], '#000000', .2),
            '--color-text' => $p['texto'],
            '--color-text-light' => self::mezclar($p['texto'], $p['tarjeta'], .35),
            '--color-border' => self::mezclar($p['texto'], $p['tarjeta'], .8),
            '--color-input-focus' => self::rgba($p['primario'], .25),
            '--color-button-hover' => self::mezclar($p['primario'], $sobrePrimario, .15),
            '--t-tarjeta' => $p['tarjeta'],
            '--t-campo' => self::mezclar($p['tarjeta'], $p['texto'], .04),
            '--t-sobre-primario' => $sobrePrimario,
            '--t-spinner' => self::rgba($sobrePrimario, .3),
        ];
    }

    /** Bloque CSS con las variables del tema de la zona (vacío para clásico y evento). */
    public static function css(Zona $zona): string
    {
        if (self::claseBody($zona) !== 'tema-dinamico') {
            return '';
        }

        $vars = collect(self::variables(self::paletaDe($zona)))->map(fn ($v, $k) => "{$k}: {$v};")->implode(' ');

        return "body.tema-dinamico { {$vars} }";
    }

    /** Estilo en línea con las variables, para vistas previas fuera del portal. */
    public static function estiloEnLinea(array $paleta): string
    {
        return collect(self::variables($paleta))->map(fn ($v, $k) => "{$k}: {$v}")->implode('; ');
    }

    /** Relación de contraste WCAG entre dos colores (1 a 21). */
    public static function contraste(string $a, string $b): float
    {
        [$l1, $l2] = [self::luminancia($a), self::luminancia($b)];

        return round((max($l1, $l2) + .05) / (min($l1, $l2) + .05), 2);
    }

    /**
     * Texto para botones y encabezado sobre el color principal: blanco si alcanza 3:1
     * (texto grande y en negritas), si no el que más contraste.
     */
    public static function textoSobre(string $color): string
    {
        $blanco = self::contraste($color, '#ffffff');

        return $blanco >= 3 || $blanco >= self::contraste($color, '#111111') ? '#ffffff' : '#111111';
    }

    public static function esHex(?string $color): bool
    {
        return is_string($color) && preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1;
    }

    protected static function rgb(string $hex): array
    {
        return array_map('hexdec', str_split(ltrim($hex, '#'), 2));
    }

    protected static function luminancia(string $hex): float
    {
        $canal = function (int $c) {
            $c /= 255;

            return $c <= .03928 ? $c / 12.92 : (($c + .055) / 1.055) ** 2.4;
        };
        [$r, $g, $b] = self::rgb($hex);

        return .2126 * $canal($r) + .7152 * $canal($g) + .0722 * $canal($b);
    }

    /** Mezcla a con b: t = 0 es a, t = 1 es b. */
    protected static function mezclar(string $a, string $b, float $t): string
    {
        $x = self::rgb($a);
        $y = self::rgb($b);

        return '#' . implode('', array_map(fn ($i) => str_pad(dechex((int) round($x[$i] + ($y[$i] - $x[$i]) * $t)), 2, '0', STR_PAD_LEFT), [0, 1, 2]));
    }

    protected static function rgba(string $hex, float $alfa): string
    {
        [$r, $g, $b] = self::rgb($hex);

        return "rgba({$r}, {$g}, {$b}, {$alfa})";
    }
}
