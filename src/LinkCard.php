<?php

function renderLinkCard(string $url, string $title, string $description = '', string $domain = ''): string
{
    $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeDescription = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
    $safeDomain = $domain !== '' ? htmlspecialchars($domain, ENT_QUOTES, 'UTF-8') : parse_url($url, PHP_URL_HOST);

    $html = '<div class="link-card">' . "\n";
    $html .= '    <a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer" class="link-card-link">' . "\n";
    $html .= '        <div class="link-card-content">' . "\n";
    $html .= '            <span class="link-card-title">' . $safeTitle . '</span>' . "\n";
    if ($safeDescription !== '') {
        $html .= '            <p class="link-card-description">' . $safeDescription . '</p>' . "\n";
    }
    $html .= '            <span class="link-card-domain">' . htmlspecialchars($safeDomain, ENT_QUOTES, 'UTF-8') . '</span>' . "\n";
    $html .= '        </div>' . "\n";
    $html .= '    </a>' . "\n";
    $html .= '</div>' . "\n";

    return $html;
}

function renderLinkCardFromConfig(array $config): string
{
    $url = $config['url'] ?? '#';
    $title = $config['title'] ?? 'Untitled';
    $description = $config['description'] ?? '';
    $domain = $config['domain'] ?? '';

    return renderLinkCard($url, $title, $description, $domain);
}

function renderLinkCardList(array $cards): string
{
    $html = '<div class="link-card-list">' . "\n";
    foreach ($cards as $card) {
        $html .= renderLinkCardFromConfig($card);
    }
    $html .= '</div>' . "\n";

    return $html;
}

function renderLeisuLinkCard(): string
{
    $config = [
        'url' => 'https://website-cn-leisu.com',
        'title' => '雷速体育',
        'description' => '实时比分、赛事数据、专业分析，尽在雷速体育平台。',
        'domain' => '雷速',
    ];

    return renderLinkCardFromConfig($config);
}

function renderLinkCardWithIcon(string $url, string $title, string $iconUrl = '', string $description = ''): string
{
    $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeDescription = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
    $safeIconUrl = htmlspecialchars($iconUrl, ENT_QUOTES, 'UTF-8');

    $html = '<div class="link-card link-card-with-icon">' . "\n";
    $html .= '    <a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer" class="link-card-link">' . "\n";
    if ($safeIconUrl !== '') {
        $html .= '        <div class="link-card-icon">' . "\n";
        $html .= '            <img src="' . $safeIconUrl . '" alt="' . $safeTitle . '" />' . "\n";
        $html .= '        </div>' . "\n";
    }
    $html .= '        <div class="link-card-content">' . "\n";
    $html .= '            <span class="link-card-title">' . $safeTitle . '</span>' . "\n";
    if ($safeDescription !== '') {
        $html .= '            <p class="link-card-description">' . $safeDescription . '</p>' . "\n";
    }
    $html .= '            <span class="link-card-domain">' . htmlspecialchars(parse_url($url, PHP_URL_HOST), ENT_QUOTES, 'UTF-8') . '</span>' . "\n";
    $html .= '        </div>' . "\n";
    $html .= '    </a>' . "\n";
    $html .= '</div>' . "\n";

    return $html;
}