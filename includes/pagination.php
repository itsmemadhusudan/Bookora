<?php
// Show simple previous and next page links
function pagination_links($page, $totalPages, $baseUrl)
{
    if ($totalPages <= 1) {
        return;
    }

    echo '<div class="pagination">';
    if ($page > 1) {
        echo '<a href="' . e($baseUrl . ($page - 1)) . '">Previous</a>';
    }
    echo '<span>Page ' . (int) $page . ' of ' . (int) $totalPages . '</span>';
    if ($page < $totalPages) {
        echo '<a href="' . e($baseUrl . ($page + 1)) . '">Next</a>';
    }
    echo '</div>';
}
