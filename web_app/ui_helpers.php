<?php
require_once __DIR__ . '/icons.php';

/**
 * Simpan pesan flash ke session.
 */
function set_flash(string $key, string $type, string $html_message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION[$key] = [
        'type'    => $type === 'error' ? 'error' : 'success',
        'message' => $html_message,
    ];
}

/**
 * Ambil dan tampilkan pesan flash satu kali.
 */
function render_flash(string $key): string
{
    if (session_status() === PHP_SESSION_NONE || !isset($_SESSION[$key])) {
        return '';
    }
    $item = $_SESSION[$key];
    unset($_SESSION[$key]);

    if (is_string($item)) {
        return $item;
    }

    $type = ($item['type'] ?? 'success') === 'error' ? 'error' : 'success';
    $icon = $type === 'error' ? svg_icon('alert', 16) : svg_icon('check', 16);
    $msg  = $item['message'] ?? '';

    return '<div class="alert ' . $type . '" role="status">'
         . '<span class="alert-icon">' . $icon . '</span>'
         . '<div class="alert-body">' . $msg . '</div>'
         . '</div>';
}

/**
 * Render baris tabel kosong yang seragam.
 */
function render_empty_row(int $colspan, string $message, string $submessage = ''): string
{
    $sub = $submessage !== '' ? '<p class="empty-sub">' . htmlspecialchars($submessage, ENT_QUOTES, 'UTF-8') . '</p>' : '';
    return '<tr><td colspan="' . $colspan . '" class="empty-cell">'
         . '<div class="empty-state">'
         . '<span class="empty-icon">' . svg_icon('database', 20) . '</span>'
         . '<p class="empty-title">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
         . $sub
         . '</div>'
         . '</td></tr>';
}

/**
 * Render bar paginasi seragam dengan angka tabular.
 */
function render_pagination(
    int $page,
    int $total_pages,
    int $total_rows,
    int $limit,
    int $offset,
    string $base_query,
    string $unit_label = 'data',
    string $extra_summary = ''
): string {
    $start = $total_rows > 0 ? ($offset + 1) : 0;
    $end   = min($offset + $limit, $total_rows);
    $sep   = $base_query !== '' ? '&' : '';

    $prev_dis = ($page <= 1) ? ' disabled' : '';
    $next_dis = ($page >= $total_pages) ? ' disabled' : '';

    $links = '';
    $links .= '<a href="?' . $base_query . $sep . 'page=' . max(1, $page - 1) . '" class="page-link' . $prev_dis . '" aria-label="Halaman sebelumnya">'
            . svg_icon('chevron-left', 14) . '<span>Prev</span></a>';

    $last_printed = 0;
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i === 1 || $i === $total_pages || ($i >= $page - 2 && $i <= $page + 2)) {
            if ($last_printed > 0 && $i - $last_printed > 1) {
                $links .= '<span class="page-ellipsis">...</span>';
            }
            $act = ($i === $page) ? ' active' : '';
            $links .= '<a href="?' . $base_query . $sep . 'page=' . $i . '" class="page-link' . $act . '">' . $i . '</a>';
            $last_printed = $i;
        }
    }

    $links .= '<a href="?' . $base_query . $sep . 'page=' . min($total_pages, $page + 1) . '" class="page-link' . $next_dis . '" aria-label="Halaman berikutnya">'
            . '<span>Next</span>' . svg_icon('chevron-right', 14) . '</a>';

    return '<div class="pagination-bar">'
         . '<div class="pagination-info tabular-nums">Menampilkan <strong>' . $start . '–' . $end . '</strong> dari <strong>' . $total_rows . '</strong> ' . htmlspecialchars($unit_label, ENT_QUOTES, 'UTF-8') . $extra_summary . '</div>'
         . '<nav class="pagination" aria-label="Navigasi halaman">' . $links . '</nav>'
         . '</div>';
}
