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

/* @PhpListFrontend/auth/login.html.twig */
class __TwigTemplate_50dfe40f2ea9b123435274f20771ee87 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 2
        return $this->parent ??= $this->load("@PhpListFrontend/base.html.twig", 2);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PhpListFrontend/auth/login.html.twig"));

        $this->parent = $this->load("@PhpListFrontend/base.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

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

        yield "phpList - ";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.page_title", [], "frontend"), "html", null, true);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 8
        yield "    <div class=\"bg-gray-200 dark:bg-slate-900\">
        <div class=\"min-h-screen flex flex-col items-center justify-center relative\">
            <div class=\"flex items-center mb-6\">
                <img src=\"";
        // line 11
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/images/logo.png", "phplist_web_frontend"), "html", null, true);
        yield "\" alt=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.logo_alt", [], "frontend"), "html", null, true);
        yield "\" width=\"180\" height=\"180\" class=\"mr-2\"/>
            </div>
            <div class=\"w-full max-w-md px-4\">
                <div class=\"bg-white dark:bg-slate-800 shadow-xl rounded-2xl overflow-hidden\">
                    <div class=\"p-8 md:p-10\">

                        <!-- Heading -->
                        <h4 class=\"text-lg font-bold mb-1 text-gray-900 dark:text-slate-100\">";
        // line 18
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.heading", [], "frontend"), "html", null, true);
        yield "</h4>
                        <p class=\"text-gray-500 dark:text-slate-350 text-sm mb-6\">
                            ";
        // line 20
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.intro", [], "frontend"), "html", null, true);
        yield "
                        </p>

                        ";
        // line 23
        if ((($tmp = (isset($context["success"]) || array_key_exists("success", $context) ? $context["success"] : (function () { throw new RuntimeError('Variable "success" does not exist.', 23, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 24
            yield "                            <div class=\"bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-600 dark:text-green-400 px-4 py-3 rounded mb-4 text-sm\">";
            yield (string) $this->escaper->escape((isset($context["success"]) || array_key_exists("success", $context) ? $context["success"] : (function () { throw new RuntimeError('Variable "success" does not exist.', 24, $this->source); })()), "html", null, true);
            yield "</div>
                        ";
        }
        // line 26
        yield "
                        ";
        // line 27
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 27, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 28
            yield "                            <div class=\"bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-3 rounded mb-4 text-sm\">";
            yield (string) $this->escaper->escape((isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 28, $this->source); })()), "html", null, true);
            yield "</div>
                        ";
        }
        // line 30
        yield "
                        <form method=\"post\">
                            ";
        // line 32
        if ((($tmp = (isset($context["redirect"]) || array_key_exists("redirect", $context) ? $context["redirect"] : (function () { throw new RuntimeError('Variable "redirect" does not exist.', 32, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 33
            yield "                                <input type=\"hidden\" name=\"redirect\" value=\"";
            yield (string) $this->escaper->escape((isset($context["redirect"]) || array_key_exists("redirect", $context) ? $context["redirect"] : (function () { throw new RuntimeError('Variable "redirect" does not exist.', 33, $this->source); })()), "html", null, true);
            yield "\">
                            ";
        }
        // line 35
        yield "                            <div class=\"mb-4\">
                                <label for=\"username\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">";
        // line 36
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.username", [], "frontend"), "html", null, true);
        yield "</label>
                                <input type=\"text\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" name=\"username\" id=\"username\" required autofocus/>
                            </div>

                            <div class=\"mb-6\">
                                <div class=\"flex justify-between items-center mb-1\">
                                    <label for=\"password\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200\">";
        // line 42
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.password", [], "frontend"), "html", null, true);
        yield "</label>
                                    <a href=\"";
        // line 43
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("forgot_password");
        yield "\" class=\"text-xs text-ext-wf1 hover:text-ext-wf3 no-underline\">";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.forgot_password", [], "frontend"), "html", null, true);
        yield "</a>
                                </div>
                                <div class=\"relative\">
                                    <input type=\"password\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 pr-10 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" id=\"password\" name=\"password\" required/>
                                    <button type=\"button\" id=\"togglePassword\" aria-label=\"";
        // line 47
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.show_password", [], "frontend"), "html", null, true);
        yield "\" aria-pressed=\"false\" data-label-show=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.show_password", [], "frontend"), "html", null, true);
        yield "\" data-label-hide=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.hide_password", [], "frontend"), "html", null, true);
        yield "\" class=\"absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300\">
                                        <svg id=\"eyeIconShow\" xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z\"/>
                                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                        </svg>
                                        <svg id=\"eyeIconHide\" xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 hidden\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88\"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class=\"mb-6\">
                                <button type=\"submit\" class=\"w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-ext-wf1 hover:bg-ext-wf3 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors\">
                                    ";
        // line 61
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.submit", [], "frontend"), "html", null, true);
        yield "
                                </button>
                            </div>

                            <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0\">
                                ";
        // line 66
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.login.restricted", [], "frontend"), "html", null, true);
        yield "
                            </p>
                        </form>
                    </div>

                    <div class=\"bg-gray-50 dark:bg-slate-900 border-t border-gray-100 dark:border-slate-700 text-center py-4 px-8\">
                        <div class=\"text-xs text-gray-500 dark:text-slate-350\">
                            <a href=\"#\" class=\"text-gray-500 dark:text-slate-350 hover:text-gray-700 dark:hover:text-slate-200 no-underline mr-2\">";
        // line 73
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.footer.documentation", [], "frontend"), "html", null, true);
        yield "</a>
                            <span class=\"text-gray-300 dark:text-slate-600\">·</span>
                            <a href=\"#\" class=\"text-gray-500 dark:text-slate-350 hover:text-gray-700 dark:hover:text-slate-200 no-underline mx-2\">";
        // line 75
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.footer.support_forum", [], "frontend"), "html", null, true);
        yield "</a>
                            <span class=\"text-gray-300 dark:text-slate-600\">·</span>
                            <span class=\"ml-2 text-gray-400 dark:text-slate-500\">";
        // line 77
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("auth.footer.version", ["version" => "4.0.0-rc1"], "frontend"), "html", null, true);
        yield "</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var toggleButton = document.getElementById(\x27togglePassword\x27);
            var passwordInput = document.getElementById(\x27password\x27);
            var eyeIconShow = document.getElementById(\x27eyeIconShow\x27);
            var eyeIconHide = document.getElementById(\x27eyeIconHide\x27);

            toggleButton.addEventListener(\x27click\x27, function () {
                var isPassword = passwordInput.type === \x27password\x27;
                passwordInput.type = isPassword ? \x27text\x27 : \x27password\x27;
                eyeIconShow.classList.toggle(\x27hidden\x27, isPassword);
                eyeIconHide.classList.toggle(\x27hidden\x27, !isPassword);
                toggleButton.setAttribute(\x27aria-pressed\x27, String(isPassword));
                toggleButton.setAttribute(\x27aria-label\x27, isPassword ? toggleButton.dataset.labelHide : toggleButton.dataset.labelShow);
            });
        })();
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PhpListFrontend/auth/login.html.twig";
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
        return array (  224 => 77,  219 => 75,  214 => 73,  204 => 66,  196 => 61,  175 => 47,  166 => 43,  162 => 42,  153 => 36,  150 => 35,  144 => 33,  142 => 32,  138 => 30,  132 => 28,  130 => 27,  127 => 26,  121 => 24,  119 => 23,  113 => 20,  108 => 18,  96 => 11,  91 => 8,  81 => 7,  63 => 5,  46 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/security/login.html.twig #}
{% extends \x27@PhpListFrontend/base.html.twig\x27 %}
{% trans_default_domain \x27frontend\x27 %}

{% block title %}phpList - {{ \x27auth.login.page_title\x27|trans }}{% endblock %}

{% block body %}
    <div class=\"bg-gray-200 dark:bg-slate-900\">
        <div class=\"min-h-screen flex flex-col items-center justify-center relative\">
            <div class=\"flex items-center mb-6\">
                <img src=\"{{ asset(\x27build/images/logo.png\x27, \x27phplist_web_frontend\x27) }}\" alt=\"{{ \x27auth.login.logo_alt\x27|trans }}\" width=\"180\" height=\"180\" class=\"mr-2\"/>
            </div>
            <div class=\"w-full max-w-md px-4\">
                <div class=\"bg-white dark:bg-slate-800 shadow-xl rounded-2xl overflow-hidden\">
                    <div class=\"p-8 md:p-10\">

                        <!-- Heading -->
                        <h4 class=\"text-lg font-bold mb-1 text-gray-900 dark:text-slate-100\">{{ \x27auth.login.heading\x27|trans }}</h4>
                        <p class=\"text-gray-500 dark:text-slate-350 text-sm mb-6\">
                            {{ \x27auth.login.intro\x27|trans }}
                        </p>

                        {% if success %}
                            <div class=\"bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-600 dark:text-green-400 px-4 py-3 rounded mb-4 text-sm\">{{ success }}</div>
                        {% endif %}

                        {% if error %}
                            <div class=\"bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-3 rounded mb-4 text-sm\">{{ error }}</div>
                        {% endif %}

                        <form method=\"post\">
                            {% if redirect %}
                                <input type=\"hidden\" name=\"redirect\" value=\"{{ redirect }}\">
                            {% endif %}
                            <div class=\"mb-4\">
                                <label for=\"username\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">{{ \x27auth.login.username\x27|trans }}</label>
                                <input type=\"text\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" name=\"username\" id=\"username\" required autofocus/>
                            </div>

                            <div class=\"mb-6\">
                                <div class=\"flex justify-between items-center mb-1\">
                                    <label for=\"password\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200\">{{ \x27auth.login.password\x27|trans }}</label>
                                    <a href=\"{{ path(\x27forgot_password\x27) }}\" class=\"text-xs text-ext-wf1 hover:text-ext-wf3 no-underline\">{{ \x27auth.login.forgot_password\x27|trans }}</a>
                                </div>
                                <div class=\"relative\">
                                    <input type=\"password\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 pr-10 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" id=\"password\" name=\"password\" required/>
                                    <button type=\"button\" id=\"togglePassword\" aria-label=\"{{ \x27auth.login.show_password\x27|trans }}\" aria-pressed=\"false\" data-label-show=\"{{ \x27auth.login.show_password\x27|trans }}\" data-label-hide=\"{{ \x27auth.login.hide_password\x27|trans }}\" class=\"absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300\">
                                        <svg id=\"eyeIconShow\" xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z\"/>
                                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                        </svg>
                                        <svg id=\"eyeIconHide\" xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5 hidden\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88\"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class=\"mb-6\">
                                <button type=\"submit\" class=\"w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-ext-wf1 hover:bg-ext-wf3 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors\">
                                    {{ \x27auth.login.submit\x27|trans }}
                                </button>
                            </div>

                            <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0\">
                                {{ \x27auth.login.restricted\x27|trans }}
                            </p>
                        </form>
                    </div>

                    <div class=\"bg-gray-50 dark:bg-slate-900 border-t border-gray-100 dark:border-slate-700 text-center py-4 px-8\">
                        <div class=\"text-xs text-gray-500 dark:text-slate-350\">
                            <a href=\"#\" class=\"text-gray-500 dark:text-slate-350 hover:text-gray-700 dark:hover:text-slate-200 no-underline mr-2\">{{ \x27auth.footer.documentation\x27|trans }}</a>
                            <span class=\"text-gray-300 dark:text-slate-600\">·</span>
                            <a href=\"#\" class=\"text-gray-500 dark:text-slate-350 hover:text-gray-700 dark:hover:text-slate-200 no-underline mx-2\">{{ \x27auth.footer.support_forum\x27|trans }}</a>
                            <span class=\"text-gray-300 dark:text-slate-600\">·</span>
                            <span class=\"ml-2 text-gray-400 dark:text-slate-500\">{{ \x27auth.footer.version\x27|trans({version: \x274.0.0-rc1\x27}) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var toggleButton = document.getElementById(\x27togglePassword\x27);
            var passwordInput = document.getElementById(\x27password\x27);
            var eyeIconShow = document.getElementById(\x27eyeIconShow\x27);
            var eyeIconHide = document.getElementById(\x27eyeIconHide\x27);

            toggleButton.addEventListener(\x27click\x27, function () {
                var isPassword = passwordInput.type === \x27password\x27;
                passwordInput.type = isPassword ? \x27text\x27 : \x27password\x27;
                eyeIconShow.classList.toggle(\x27hidden\x27, isPassword);
                eyeIconHide.classList.toggle(\x27hidden\x27, !isPassword);
                toggleButton.setAttribute(\x27aria-pressed\x27, String(isPassword));
                toggleButton.setAttribute(\x27aria-label\x27, isPassword ? toggleButton.dataset.labelHide : toggleButton.dataset.labelShow);
            });
        })();
    </script>
{% endblock %}
", "@PhpListFrontend/auth/login.html.twig", "/home/runner/work/phplist3/phplist3/public_html/lists/base/vendor/phplist/web-frontend/templates/auth/login.html.twig");
    }
}
