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

/* @PhpListFrontend/auth/forgot_password.html.twig */
class __TwigTemplate_8ebf896c8dd4e5a80d20b46bd96e453e extends Template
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
        // line 1
        return $this->parent ??= $this->load("@PhpListFrontend/base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PhpListFrontend/auth/forgot_password.html.twig"));

        $this->parent = $this->load("@PhpListFrontend/base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "phpList - Forgot Password";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "    <div class=\"bg-gray-200 dark:bg-slate-900\">
        <div class=\"min-h-screen flex flex-col items-center justify-center relative\">
            <div class=\"flex items-center mb-6\">
                <img src=\"";
        // line 9
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/images/logo.png", "phplist_web_frontend"), "html", null, true);
        yield "\" alt=\"phpList icon\" width=\"180\" height=\"180\" class=\"mr-2\"/>
            </div>
            <div class=\"w-full max-w-md px-4\">
                <div class=\"bg-white dark:bg-slate-800 shadow-xl rounded-2xl overflow-hidden\">
                    <div class=\"p-8 md:p-10\">

                        <!-- Heading -->
                        <h4 class=\"text-lg font-bold mb-1 text-gray-900 dark:text-slate-100\">Forgot your password?</h4>
                        <p class=\"text-gray-500 dark:text-slate-350 text-sm mb-6\">
                            Enter the email address associated with your account and we\x27ll send you a link to reset your password.
                        </p>

                        ";
        // line 21
        if ((($tmp = (isset($context["success"]) || array_key_exists("success", $context) ? $context["success"] : (function () { throw new RuntimeError('Variable "success" does not exist.', 21, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 22
            yield "                            <div class=\"bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-600 dark:text-green-400 px-4 py-3 rounded mb-4 text-sm\">";
            yield (string) $this->escaper->escape((isset($context["success"]) || array_key_exists("success", $context) ? $context["success"] : (function () { throw new RuntimeError('Variable "success" does not exist.', 22, $this->source); })()), "html", null, true);
            yield "</div>
                        ";
        }
        // line 24
        yield "
                        ";
        // line 25
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 26
            yield "                            <div class=\"bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-3 rounded mb-4 text-sm\">";
            yield (string) $this->escaper->escape((isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 26, $this->source); })()), "html", null, true);
            yield "</div>
                        ";
        }
        // line 28
        yield "
                        ";
        // line 29
        if ( !(($tmp = (isset($context["success"]) || array_key_exists("success", $context) ? $context["success"] : (function () { throw new RuntimeError('Variable "success" does not exist.', 29, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "                            <form method=\"post\">
                                <div class=\"mb-6\">
                                    <label for=\"email\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">Email</label>
                                    <input type=\"email\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" name=\"email\" id=\"email\" required autofocus/>
                                </div>

                                <div class=\"mb-6\">
                                    <button type=\"submit\" class=\"w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-ext-wf1 hover:bg-ext-wf3 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors\">
                                        Send Reset Link
                                    </button>
                                </div>
                            </form>
                        ";
        }
        // line 43
        yield "
                        <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0\">
                            <a href=\"";
        // line 45
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
        yield "\" class=\"text-ext-wf1 hover:text-ext-wf3 no-underline\">Back to sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PhpListFrontend/auth/forgot_password.html.twig";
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
        return array (  153 => 45,  149 => 43,  134 => 30,  132 => 29,  129 => 28,  123 => 26,  121 => 25,  118 => 24,  112 => 22,  110 => 21,  95 => 9,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@PhpListFrontend/base.html.twig\x27 %}

{% block title %}phpList - Forgot Password{% endblock %}

{% block body %}
    <div class=\"bg-gray-200 dark:bg-slate-900\">
        <div class=\"min-h-screen flex flex-col items-center justify-center relative\">
            <div class=\"flex items-center mb-6\">
                <img src=\"{{ asset(\x27build/images/logo.png\x27, \x27phplist_web_frontend\x27) }}\" alt=\"phpList icon\" width=\"180\" height=\"180\" class=\"mr-2\"/>
            </div>
            <div class=\"w-full max-w-md px-4\">
                <div class=\"bg-white dark:bg-slate-800 shadow-xl rounded-2xl overflow-hidden\">
                    <div class=\"p-8 md:p-10\">

                        <!-- Heading -->
                        <h4 class=\"text-lg font-bold mb-1 text-gray-900 dark:text-slate-100\">Forgot your password?</h4>
                        <p class=\"text-gray-500 dark:text-slate-350 text-sm mb-6\">
                            Enter the email address associated with your account and we\x27ll send you a link to reset your password.
                        </p>

                        {% if success %}
                            <div class=\"bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-600 dark:text-green-400 px-4 py-3 rounded mb-4 text-sm\">{{ success }}</div>
                        {% endif %}

                        {% if error %}
                            <div class=\"bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-3 rounded mb-4 text-sm\">{{ error }}</div>
                        {% endif %}

                        {% if not success %}
                            <form method=\"post\">
                                <div class=\"mb-6\">
                                    <label for=\"email\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">Email</label>
                                    <input type=\"email\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" name=\"email\" id=\"email\" required autofocus/>
                                </div>

                                <div class=\"mb-6\">
                                    <button type=\"submit\" class=\"w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-ext-wf1 hover:bg-ext-wf3 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors\">
                                        Send Reset Link
                                    </button>
                                </div>
                            </form>
                        {% endif %}

                        <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0\">
                            <a href=\"{{ path(\x27login\x27) }}\" class=\"text-ext-wf1 hover:text-ext-wf3 no-underline\">Back to sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
{% endblock %}
", "@PhpListFrontend/auth/forgot_password.html.twig", "/home/runner/work/phplist3/phplist3/public_html/lists/base/vendor/phplist/web-frontend/templates/auth/forgot_password.html.twig");
    }
}
