<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Stores the default settings for the ContentSecurityPolicy, if you
 * choose to use it. The values here will be read in and set as defaults
 * for the site. If needed, they can be overridden on a page-by-page basis.
 *
 * Suggested reference for explanations:
 *
 * @see https://www.html5rocks.com/en/tutorials/security/content-security-policy/
 */
class ContentSecurityPolicy extends BaseConfig
{
    // -------------------------------------------------------------------------
    // Broadbrush CSP management
    // -------------------------------------------------------------------------

    /**
     * Default CSP report context
     */
    public bool $reportOnly = false;

    /**
     * Specifies a URL where a browser will send reports
     * when a content security policy is violated.
     */
    public ?string $reportURI = null;

    /**
     * Instructs user agents to rewrite URL schemes, changing
     * HTTP to HTTPS. This directive is for websites with
     * large numbers of old URLs that need to be rewritten.
     */
    public bool $upgradeInsecureRequests = true;

    // Seguranca: reescreve HTTP para HTTPS em recursos inline

    // -------------------------------------------------------------------------
    // Sources allowed
    // Note: once you set a policy to 'none', it cannot be further restricted
    // -------------------------------------------------------------------------

    /**
     * Will default to self if not overridden
     *
     * @var string|string[]|null
     */
    public $defaultSrc;

    /**
     * Lists allowed scripts' URLs.
     * Domínios do gov.br, VLibras (plugin oficial é servido por CDN), Font Awesome e CDN padrão.
     * 'unsafe-hashes' cobre handlers inline auditados (ex.: window.toggleContrast()).
     *
     * @var string|string[]
     */
    public $scriptSrc = [
        'self',
        'https://vlibras.gov.br',
        'https://cdngovbr-ds.estaleiro.serpro.gov.br',
        'https://cdnjs.cloudflare.com',
        'https://cdn.jsdelivr.net',
        'unsafe-hashes',
        'sha256-3RGTS3FssO+DNdFyEDSzvhU/w5fwaYfkWDZW5vM6aKk=',
    ];

    /**
     * Lists allowed stylesheets' URLs.
     * Domínios do gov.br, Font Awesome e CDN padrão.
     *
     * @var string|string[]
     */
    public $styleSrc = [
        'self',
        'https://cdngovbr-ds.estaleiro.serpro.gov.br',
        'https://cdnjs.cloudflare.com',
    ];

    /**
     * Defines the origins from which images can be loaded.
     * Permite 'self' e data URIs (ex.: SVG inline do gov.br e ícones base64).
     *
     * @var string|string[]
     */
    public $imageSrc = ['self', 'data:'];

    /**
     * Restricts the URLs that can appear in a page's `<base>` element.
     *
     * Will default to self if not overridden
     *
     * @var string|string[]|null
     */
    public $baseURI;

    /**
     * Lists the URLs for workers and embedded frame contents
     *
     * @var string|string[]
     */
    public $childSrc = 'self';

    /**
     * Limits the origins that you can connect to (via XHR,
     * WebSockets, and EventSource).
     *
     * @var string|string[]
     */
    public $connectSrc = 'self';

    /**
     * Specifies the origins that can serve web fonts.
     * Fontes Rawline (gov.br) e Font Awesome servidas por CDN.
     *
     * @var string|string[]
     */
    public $fontSrc = [
        'self',
        'https://cdngovbr-ds.estaleiro.serpro.gov.br',
        'https://cdnjs.cloudflare.com',
    ];

    /**
     * Lists valid endpoints for submission from `<form>` tags.
     *
     * @var string|string[]
     */
    public $formAction = 'self';

    /**
     * Specifies the sources that can embed the current page.
     * This directive applies to `<frame>`, `<iframe>`, `<embed>`,
     * and `<applet>` tags. This directive can't be used in
     * `<meta>` tags and applies only to non-HTML resources.
     *
     * @var string|string[]|null
     */
    public $frameAncestors;

    /**
     * The frame-src directive restricts the URLs which may
     * be loaded into nested browsing contexts.
     *
     * @var array|string|null
     */
    public $frameSrc;

    /**
     * Restricts the origins allowed to deliver video and audio.
     *
     * @var string|string[]|null
     */
    public $mediaSrc;

    /**
     * Allows control over Flash and other plugins.
     *
     * @var string|string[]
     */
    public $objectSrc = 'self';

    /**
     * @var string|string[]|null
     */
    public $manifestSrc;

    /**
     * Limits the kinds of plugins a page may invoke.
     *
     * @var string|string[]|null
     */
    public $pluginTypes;

    /**
     * List of actions allowed.
     *
     * @var string|string[]|null
     */
    public $sandbox;

    /**
     * Nonce tag for style
     */
    public string $styleNonceTag = '{csp-style-nonce}';

    /**
     * Nonce tag for script
     */
    public string $scriptNonceTag = '{csp-script-nonce}';

    /**
     * Replace nonce tag automatically
     */
    public bool $autoNonce = true;
}
