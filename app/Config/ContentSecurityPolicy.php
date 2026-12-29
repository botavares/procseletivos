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
    public bool $reportOnly = true;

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
     * Hash de string vazia: handlers "onxxx=''" atribuídos por jquery.maskedinput.js (admin).
     *
     * @var string|string[]
     */
    public $scriptSrc = [
        'self',
        'https://vlibras.gov.br',
        'https://cdngovbr-ds.estaleiro.serpro.gov.br',
        'https://cdnjs.cloudflare.com',
        'https://cdn.jsdelivr.net',
        'https://us-assets.i.posthog.com',
        'unsafe-hashes',
        'sha256-3RGTS3FssO+DNdFyEDSzvhU/w5fwaYfkWDZW5vM6aKk=',
        'sha256-47DEQpj8HBSa+/TImW+5JCeuQeRkm5NMpJWZG3hSuFU=',
    ];

    /**
     * Lists allowed stylesheets' URLs.
     * Domínios do gov.br, Google Fonts (admin), Font Awesome e CDN padrão.
     * 'unsafe-hashes' + hash do VLibras cobrem estilos inline aplicados pelo plugin oficial.
     * Hashes do admin (Report-Only Dashboard/tables): 'display:none' e '1'/'0' são atributos
     * de estilo aplicados pelo DataTables em runtime; ixVUG é o <style> injetado por
     * all.min.js (Font Awesome 6).
     *
     * @var string|string[]
     */
    public $styleSrc = [
        'self',
        'https://cdngovbr-ds.estaleiro.serpro.gov.br',
        'https://cdnjs.cloudflare.com',
        'https://fonts.googleapis.com',
        'unsafe-hashes',
        'sha256-eUb4QNOqGDF5+49sdjTMcZSJwJagVldqY68xFObUKcE=',
        'sha256-6yGv3aB3hfTEfPXLLsjWJS7qLg4GUsRrepEaeQbZIY0=',
        'sha256-awytb91xnVLWJuWz5AwdV5dAJPERvSsx0KrWWhJuNnM=',
        'sha256-aONVQQvH1cFuvg38jkGtM/thDaulvTnuyax++NvB8kA=',
        'sha256-aqNNdDLnnrDOnTNdkJpYlAxKVJtLt9CtFLklmInuUAE=',
        'sha256-a4ayc/80/OGda4BO/1o/V0etpOqiLx1JwB5S3beHW0s=',
        'sha256-X+zrZv/IbzjZUnhsbWlsecLbwjndTpG0ZynXOif7V+k=',
        'sha256-ixVUGs3ai0rMA0pgIVBN0KVlYbQip7/5SGmnUwJPNqE=',
    ];

    /**
     * Defines the origins from which images can be loaded.
     * Permite 'self', data URIs (ex.: SVG inline do gov.br e ícones base64)
     * e a CDN usada pelo VLibras (imagens do plugin).
     *
     * @var string|string[]
     */
    public $imageSrc = [
        'self',
        'data:',
        'https://cdn.jsdelivr.net',
        'https://vlibras.gov.br',
    ];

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
    public $connectSrc = [
        'self',
        'https://cdn.jsdelivr.net',
        'https://us.i.posthog.com',
        'https://vlibras.gov.br',
        'https://traducao2.vlibras.gov.br',
        'https://traducao2-dth.vlibras.gov.br',
        'https://dicionario2.vlibras.gov.br',
        'https://dicionario2-dth.vlibras.gov.br',
        'https://repositorio.vlibras.gov.br',
        'https://repositorio-dth.vlibras.gov.br',
    ];

    /**
     * Specifies the origins that can serve web fonts.
     * Fontes Rawline (gov.br), Google Fonts e Font Awesome servidas por CDN.
     *
     * @var string|string[]
     */
    public $fontSrc = [
        'self',
        'https://cdngovbr-ds.estaleiro.serpro.gov.br',
        'https://cdnjs.cloudflare.com',
        'https://fonts.gstatic.com',
        'https://vlibras.gov.br',
        'https://cdn.jsdelivr.net',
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
    public $frameSrc = [
        'self',
        'https://cdn.jsdelivr.net',
        'https://vlibras.gov.br',
    ];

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
