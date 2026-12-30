<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @PhpListFrontend/base.html.twig */
class __TwigTemplate_85ccbb77056c4f04f7d6f27779fb3aa7 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'javascripts' => [$this, 'block_javascripts'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PhpListFrontend/base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"";
        // line 2
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::replace((((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 2, $this->source); })()), "request", [], "any", false, false, false, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 2, $this->source); })()), "request", [], "any", false, false, false, 2), "locale", [], "any", false, false, false, 2)) : ("en")), ["_" => "-"]), "html", null, true);
        yield "\">
<head>
    <meta charset=\"UTF-8\">
    <title>";
        // line 5
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <meta id=\"api-config\" data-api-base-url=\"";
        // line 7
        yield (string) $this->escaper->escape((isset($context["api_base_url"]) || array_key_exists("api_base_url", $context) ? $context["api_base_url"] : (function () { throw new RuntimeError('Variable "api_base_url" does not exist.', 7, $this->source); })()), "html", null, true);
        yield "\">
    <link rel=\"stylesheet\" href=\"";
        // line 8
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/app.css", "phplist_web_frontend"), "html", null, true);
        yield "\">
    <link rel=\"stylesheet\" href=\"";
        // line 9
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/styles.css", "phplist_web_frontend"), "html", null, true);
        yield "\">
    <script>
        (function () {
            var stored = localStorage.getItem(\x27color-scheme\x27);
            var prefersDark = window.matchMedia(\x27(prefers-color-scheme: dark)\x27).matches;
            if (stored ? stored === \x27dark\x27 : prefersDark) {
                document.documentElement.classList.add(\x27dark\x27);
            }
        })();
    </script>

    ";
        // line 20
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 24
        yield "
</head>
<body>
<main class=\"\">
    ";
        // line 28
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 29
        yield "</main>
</body>
</html>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "phpList";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 20
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 21
        yield "        <script src=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/runtime.js", "phplist_web_frontend"), "html", null, true);
        yield "\" defer></script>
        <script src=\"";
        // line 22
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/app.js", "phplist_web_frontend"), "html", null, true);
        yield "\" defer></script>
    ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PhpListFrontend/base.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  152 => 28,  142 => 22,  137 => 21,  127 => 20,  110 => 5,  99 => 29,  97 => 28,  91 => 24,  89 => 20,  75 => 9,  71 => 8,  67 => 7,  62 => 5,  56 => 2,  53 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"{{ (app.request ? app.request.locale : \x27en\x27)|replace({\x27_\x27: \x27-\x27}) }}\">
<head>
    <meta charset=\"UTF-8\">
    <title>{% block title %}phpList{% endblock %}</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <meta id=\"api-config\" data-api-base-url=\"{{ api_base_url }}\">
    <link rel=\"stylesheet\" href=\"{{ asset(\x27build/app.css\x27, \x27phplist_web_frontend\x27) }}\">
    <link rel=\"stylesheet\" href=\"{{ asset(\x27build/styles.css\x27, \x27phplist_web_frontend\x27) }}\">
    <script>
        (function () {
            var stored = localStorage.getItem(\x27color-scheme\x27);
            var prefersDark = window.matchMedia(\x27(prefers-color-scheme: dark)\x27).matches;
            if (stored ? stored === \x27dark\x27 : prefersDark) {
                document.documentElement.classList.add(\x27dark\x27);
            }
        })();
    </script>

    {% block javascripts %}
        <script src=\"{{ asset(\x27build/runtime.js\x27, \x27phplist_web_frontend\x27) }}\" defer></script>
        <script src=\"{{ asset(\x27build/app.js\x27, \x27phplist_web_frontend\x27) }}\" defer></script>
    {% endblock %}

</head>
<body>
<main class=\"\">
    {% block body %}{% endblock %}
</main>
</body>
</html>
", "@PhpListFrontend/base.html.twig", "/home/runner/work/phplist3/phplist3/public_html/lists/base/vendor/phplist/web-frontend/templates/base.html.twig");
    }
}
