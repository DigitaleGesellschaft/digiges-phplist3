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

/* @PhpListFrontend/auth/reset_password.html.twig */
class __TwigTemplate_ecf5ecac100e6f77fbc789e3aabfbac9 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PhpListFrontend/auth/reset_password.html.twig"));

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

        yield "phpList - Reset Password";
        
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
                        <h4 class=\"text-lg font-bold mb-1 text-gray-900 dark:text-slate-100\">Reset your password</h4>
                        <p class=\"text-gray-500 dark:text-slate-350 text-sm mb-6\">
                            Choose a new password for your account.
                        </p>

                        ";
        // line 21
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 21, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 22
            yield "                            <div class=\"bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-3 rounded mb-4 text-sm\">";
            yield (string) $this->escaper->escape((isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 22, $this->source); })()), "html", null, true);
            yield "</div>
                        ";
        }
        // line 24
        yield "
                        ";
        // line 25
        if ((($tmp = (isset($context["token"]) || array_key_exists("token", $context) ? $context["token"] : (function () { throw new RuntimeError('Variable "token" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 26
            yield "                            <form method=\"post\">
                                <input type=\"hidden\" name=\"token\" value=\"";
            // line 27
            yield (string) $this->escaper->escape((isset($context["token"]) || array_key_exists("token", $context) ? $context["token"] : (function () { throw new RuntimeError('Variable "token" does not exist.', 27, $this->source); })()), "html", null, true);
            yield "\">

                                <div class=\"mb-4\">
                                    <label for=\"newPassword\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">New password</label>
                                    <div class=\"relative\">
                                        <input type=\"password\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 pr-10 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" id=\"newPassword\" name=\"newPassword\" minlength=\"8\" required autofocus/>
                                        <button type=\"button\" data-password-toggle=\"newPassword\" aria-label=\"Show password\" aria-pressed=\"false\" class=\"absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300\">
                                            <svg class=\"h-5 w-5 js-eye-show\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z\"/>
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                            </svg>
                                            <svg class=\"h-5 w-5 js-eye-hide hidden\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88\"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class=\"mb-6\">
                                    <label for=\"confirmPassword\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">Confirm new password</label>
                                    <div class=\"relative\">
                                        <input type=\"password\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 pr-10 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" id=\"confirmPassword\" name=\"confirmPassword\" minlength=\"8\" required/>
                                        <button type=\"button\" data-password-toggle=\"confirmPassword\" aria-label=\"Show password\" aria-pressed=\"false\" class=\"absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300\">
                                            <svg class=\"h-5 w-5 js-eye-show\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z\"/>
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                            </svg>
                                            <svg class=\"h-5 w-5 js-eye-hide hidden\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88\"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class=\"mb-6\">
                                    <button type=\"submit\" class=\"w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-ext-wf1 hover:bg-ext-wf3 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors\">
                                        Reset Password
                                    </button>
                                </div>
                            </form>
                        ";
        } else {
            // line 68
            yield "                            <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0\">
                                <a href=\"";
            // line 69
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("forgot_password");
            yield "\" class=\"text-ext-wf1 hover:text-ext-wf3 no-underline\">Request a new reset link</a>
                            </p>
                        ";
        }
        // line 72
        yield "
                        <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0 mt-4\">
                            <a href=\"";
        // line 74
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
        yield "\" class=\"text-ext-wf1 hover:text-ext-wf3 no-underline\">Back to sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            document.querySelectorAll(\x27[data-password-toggle]\x27).forEach(function (toggleButton) {
                var input = document.getElementById(toggleButton.getAttribute(\x27data-password-toggle\x27));
                var eyeIconShow = toggleButton.querySelector(\x27.js-eye-show\x27);
                var eyeIconHide = toggleButton.querySelector(\x27.js-eye-hide\x27);

                toggleButton.addEventListener(\x27click\x27, function () {
                    var isPassword = input.type === \x27password\x27;
                    input.type = isPassword ? \x27text\x27 : \x27password\x27;
                    eyeIconShow.classList.toggle(\x27hidden\x27, isPassword);
                    eyeIconHide.classList.toggle(\x27hidden\x27, !isPassword);
                    toggleButton.setAttribute(\x27aria-pressed\x27, String(isPassword));
                    toggleButton.setAttribute(\x27aria-label\x27, isPassword ? \x27Hide password\x27 : \x27Show password\x27);
                });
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
        return "@PhpListFrontend/auth/reset_password.html.twig";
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
        return array (  183 => 74,  179 => 72,  173 => 69,  170 => 68,  126 => 27,  123 => 26,  121 => 25,  118 => 24,  112 => 22,  110 => 21,  95 => 9,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@PhpListFrontend/base.html.twig\x27 %}

{% block title %}phpList - Reset Password{% endblock %}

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
                        <h4 class=\"text-lg font-bold mb-1 text-gray-900 dark:text-slate-100\">Reset your password</h4>
                        <p class=\"text-gray-500 dark:text-slate-350 text-sm mb-6\">
                            Choose a new password for your account.
                        </p>

                        {% if error %}
                            <div class=\"bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-3 rounded mb-4 text-sm\">{{ error }}</div>
                        {% endif %}

                        {% if token %}
                            <form method=\"post\">
                                <input type=\"hidden\" name=\"token\" value=\"{{ token }}\">

                                <div class=\"mb-4\">
                                    <label for=\"newPassword\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">New password</label>
                                    <div class=\"relative\">
                                        <input type=\"password\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 pr-10 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" id=\"newPassword\" name=\"newPassword\" minlength=\"8\" required autofocus/>
                                        <button type=\"button\" data-password-toggle=\"newPassword\" aria-label=\"Show password\" aria-pressed=\"false\" class=\"absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300\">
                                            <svg class=\"h-5 w-5 js-eye-show\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z\"/>
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                            </svg>
                                            <svg class=\"h-5 w-5 js-eye-hide hidden\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88\"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class=\"mb-6\">
                                    <label for=\"confirmPassword\" class=\"block text-sm font-semibold text-gray-700 dark:text-slate-200 mb-1\">Confirm new password</label>
                                    <div class=\"relative\">
                                        <input type=\"password\" class=\"block w-full border border-gray-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 rounded-md shadow-sm py-2 px-3 pr-10 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm\" id=\"confirmPassword\" name=\"confirmPassword\" minlength=\"8\" required/>
                                        <button type=\"button\" data-password-toggle=\"confirmPassword\" aria-label=\"Show password\" aria-pressed=\"false\" class=\"absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300\">
                                            <svg class=\"h-5 w-5 js-eye-show\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z\"/>
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>
                                            </svg>
                                            <svg class=\"h-5 w-5 js-eye-hide hidden\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"1.5\">
                                                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88\"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class=\"mb-6\">
                                    <button type=\"submit\" class=\"w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-ext-wf1 hover:bg-ext-wf3 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors\">
                                        Reset Password
                                    </button>
                                </div>
                            </form>
                        {% else %}
                            <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0\">
                                <a href=\"{{ path(\x27forgot_password\x27) }}\" class=\"text-ext-wf1 hover:text-ext-wf3 no-underline\">Request a new reset link</a>
                            </p>
                        {% endif %}

                        <p class=\"text-center text-gray-500 dark:text-slate-350 text-xs mb-0 mt-4\">
                            <a href=\"{{ path(\x27login\x27) }}\" class=\"text-ext-wf1 hover:text-ext-wf3 no-underline\">Back to sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            document.querySelectorAll(\x27[data-password-toggle]\x27).forEach(function (toggleButton) {
                var input = document.getElementById(toggleButton.getAttribute(\x27data-password-toggle\x27));
                var eyeIconShow = toggleButton.querySelector(\x27.js-eye-show\x27);
                var eyeIconHide = toggleButton.querySelector(\x27.js-eye-hide\x27);

                toggleButton.addEventListener(\x27click\x27, function () {
                    var isPassword = input.type === \x27password\x27;
                    input.type = isPassword ? \x27text\x27 : \x27password\x27;
                    eyeIconShow.classList.toggle(\x27hidden\x27, isPassword);
                    eyeIconHide.classList.toggle(\x27hidden\x27, !isPassword);
                    toggleButton.setAttribute(\x27aria-pressed\x27, String(isPassword));
                    toggleButton.setAttribute(\x27aria-label\x27, isPassword ? \x27Hide password\x27 : \x27Show password\x27);
                });
            });
        })();
    </script>
{% endblock %}
", "@PhpListFrontend/auth/reset_password.html.twig", "/home/runner/work/phplist3/phplist3/public_html/lists/base/vendor/phplist/web-frontend/templates/auth/reset_password.html.twig");
    }
}
