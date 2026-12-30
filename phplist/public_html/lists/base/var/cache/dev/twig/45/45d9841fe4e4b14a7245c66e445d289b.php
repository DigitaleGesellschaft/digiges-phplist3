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

/* @PhpListFrontend/public/unsubscribe.html.twig */
class __TwigTemplate_49b97791dc32dc8c278007853d2a6143 extends Template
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
        return $this->parent ??= $this->load("@PhpListFrontend/public/base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PhpListFrontend/public/unsubscribe.html.twig"));

        $this->parent = $this->load("@PhpListFrontend/public/base.html.twig", 1);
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

        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 3, $this->source); })()), "strUnsubscribeTitle", [], "any", false, false, false, 3), "html", null, true);
        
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
        yield "    <div class=\"legacy-page-shell\">
        <section class=\"legacy-card\">

            ";
        // line 9
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "intro", [], "array", true, true, false, 9) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 9, $this->source); })()), "intro", [], "array", false, false, false, 9)))) {
            // line 10
            yield "                <div class=\"legacy-html-text\">";
            yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 10, $this->source); })()), "intro", [], "array", false, false, false, 10);
            yield "</div>
            ";
        }
        // line 12
        yield "
            ";
        // line 13
        if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["form_errors"]) || array_key_exists("form_errors", $context) ? $context["form_errors"] : (function () { throw new RuntimeError('Variable "form_errors" does not exist.', 13, $this->source); })()))) {
            // line 14
            yield "                <div class=\"legacy-error-box\">
                    ";
            // line 15
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["form_errors"]) || array_key_exists("form_errors", $context) ? $context["form_errors"] : (function () { throw new RuntimeError('Variable "form_errors" does not exist.', 15, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
                // line 16
                yield "                        <p>";
                yield (string) $this->escaper->escape($context["error"], "html", null, true);
                yield "</p>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['error'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 18
            yield "                </div>
            ";
        }
        // line 20
        yield "
            ";
        // line 21
        if ((($tmp = (isset($context["success"]) || array_key_exists("success", $context) ? $context["success"] : (function () { throw new RuntimeError('Variable "success" does not exist.', 21, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 22
            yield "                <div class=\"legacy-html-text\">";
            yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 22, $this->source); })()), "strUnsubscribeDone", [], "any", false, false, false, 22);
            yield "</div>
            ";
        } else {
            // line 24
            yield "                <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_unsubscribe", ["pageId" => (isset($context["page_id"]) || array_key_exists("page_id", $context) ? $context["page_id"] : (function () { throw new RuntimeError('Variable "page_id" does not exist.', 24, $this->source); })())]), "html", null, true);
            yield "\" class=\"legacy-form\" novalidate>

                    <div class=\"legacy-field-group\">
                        <label class=\"legacy-label\" for=\"email\">";
            // line 27
            yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strEnterEmail", [], "any", true, true, false, 27)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 27, $this->source); })()), "strEnterEmail", [], "any", false, false, false, 27), "Email")) : ("Email")), "html", null, true);
            yield " *</label>
                        <input id=\"email\" name=\"email\" type=\"email\" class=\"legacy-input\" value=\"";
            // line 28
            yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["form_data"] ?? null), "email", [], "any", true, true, false, 28)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 28, $this->source); })()), "email", [], "any", false, false, false, 28), "")) : ("")), "html", null, true);
            yield "\" required autocomplete=\"email\">
                    </div>

                    <button type=\"submit\" class=\"legacy-button\">";
            // line 31
            yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strContinue", [], "any", true, true, false, 31)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 31, $this->source); })()), "strContinue", [], "any", false, false, false, 31), "Unsubscribe")) : ("Unsubscribe")), "html", null, true);
            yield "</button>
                </form>
            ";
        }
        // line 34
        yield "
        </section>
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
        return "@PhpListFrontend/public/unsubscribe.html.twig";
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
        return array (  163 => 34,  157 => 31,  151 => 28,  147 => 27,  140 => 24,  134 => 22,  132 => 21,  129 => 20,  125 => 18,  115 => 16,  111 => 15,  108 => 14,  106 => 13,  103 => 12,  97 => 10,  95 => 9,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@PhpListFrontend/public/base.html.twig\x27 %}

{% block title %}{{ language_texts.strUnsubscribeTitle }}{% endblock %}

{% block body %}
    <div class=\"legacy-page-shell\">
        <section class=\"legacy-card\">

            {% if data[\x27intro\x27] is defined and data[\x27intro\x27] is not empty %}
                <div class=\"legacy-html-text\">{{ data[\x27intro\x27]|raw }}</div>
            {% endif %}

            {% if form_errors is not empty %}
                <div class=\"legacy-error-box\">
                    {% for error in form_errors %}
                        <p>{{ error }}</p>
                    {% endfor %}
                </div>
            {% endif %}

            {% if success %}
                <div class=\"legacy-html-text\">{{ language_texts.strUnsubscribeDone|raw }}</div>
            {% else %}
                <form method=\"post\" action=\"{{ path(\x27public_unsubscribe\x27, { pageId: page_id }) }}\" class=\"legacy-form\" novalidate>

                    <div class=\"legacy-field-group\">
                        <label class=\"legacy-label\" for=\"email\">{{ language_texts.strEnterEmail|default(\x27Email\x27) }} *</label>
                        <input id=\"email\" name=\"email\" type=\"email\" class=\"legacy-input\" value=\"{{ form_data.email|default(\x27\x27) }}\" required autocomplete=\"email\">
                    </div>

                    <button type=\"submit\" class=\"legacy-button\">{{ language_texts.strContinue|default(\x27Unsubscribe\x27) }}</button>
                </form>
            {% endif %}

        </section>
    </div>
{% endblock %}
", "@PhpListFrontend/public/unsubscribe.html.twig", "/home/runner/work/phplist3/phplist3/public_html/lists/base/vendor/phplist/web-frontend/templates/public/unsubscribe.html.twig");
    }
}
