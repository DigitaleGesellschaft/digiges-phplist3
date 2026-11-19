<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @PhpListFrontend/public/subscribe.html.twig */
class __TwigTemplate_841b073ffb5d78a57b4df7589ed3d371 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "@PhpListFrontend/public/base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PhpListFrontend/public/subscribe.html.twig"));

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

        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strSubscribeTitle", [], "any", true, true, false, 3)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 3, $this->source); })()), "strSubscribeTitle", [], "any", false, false, false, 3), "Subscribe")) : ("Subscribe")), "html", null, true);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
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
        if ((($tmp = (isset($context["success_html"]) || array_key_exists("success_html", $context) ? $context["success_html"] : (function () { throw new RuntimeError('Variable "success_html" does not exist.', 9, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 10
            yield "                <div class=\"legacy-html-text\">";
            yield (string) (isset($context["success_html"]) || array_key_exists("success_html", $context) ? $context["success_html"] : (function () { throw new RuntimeError('Variable "success_html" does not exist.', 10, $this->source); })());
            yield "</div>
            ";
        } else {
            // line 12
            yield "
                ";
            // line 13
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "intro", [], "array", true, true, false, 13) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 13, $this->source); })()), "intro", [], "array", false, false, false, 13)))) {
                // line 14
                yield "                    <div class=\"legacy-html-text\">";
                yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 14, $this->source); })()), "intro", [], "array", false, false, false, 14);
                yield "</div>
                ";
            }
            // line 16
            yield "
                <div class=\"legacy-required-note\">
                    * ";
            // line 18
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strRequired", [], "any", true, true, false, 18)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 18, $this->source); })()), "strRequired", [], "any", false, false, false, 18), "required fields are marked red")) : ("required fields are marked red")), "html", null, true);
            yield "
                </div>

                ";
            // line 21
            if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["form_errors"]) || array_key_exists("form_errors", $context) ? $context["form_errors"] : (function () { throw new RuntimeError('Variable "form_errors" does not exist.', 21, $this->source); })()))) {
                // line 22
                yield "                    <div class=\"legacy-error-box\">
                        ";
                // line 23
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["form_errors"]) || array_key_exists("form_errors", $context) ? $context["form_errors"] : (function () { throw new RuntimeError('Variable "form_errors" does not exist.', 23, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
                    // line 24
                    yield "                            <p>";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["error"], "html", null, true);
                    yield "</p>
                        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['error'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 26
                yield "                    </div>
                ";
            }
            // line 28
            yield "                <form method=\"post\" action=\"";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_subscribe", ["pageId" => (isset($context["page_id"]) || array_key_exists("page_id", $context) ? $context["page_id"] : (function () { throw new RuntimeError('Variable "page_id" does not exist.', 28, $this->source); })())]), "html", null, true);
            yield "\" class=\"legacy-form\" novalidate>
                    ";
            // line 29
            if ( !(null === (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 29, $this->source); })()))) {
                // line 30
                yield "                        <div class=\"adminmessage\">
                            <p><b>You are logged in as administrator (";
                // line 31
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["admin"]) || array_key_exists("admin", $context) ? $context["admin"] : (function () { throw new RuntimeError('Variable "admin" does not exist.', 31, $this->source); })()), "loginName", [], "any", false, false, false, 31), "html", null, true);
                yield ") of this phpList system</b></p>
                            <p>You are therefore offered the following choice, which your subscribers will not see when they load this page.</p>
                            <p><a href=\"";
                // line 33
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["admin_page_url"]) || array_key_exists("admin_page_url", $context) ? $context["admin_page_url"] : (function () { throw new RuntimeError('Variable "admin_page_url" does not exist.', 33, $this->source); })()), "html", null, true);
                yield "\" class=\"button\">Go back to admin area</a></p>
                            <p>
                                <b>Please choose</b><br>
                                <label><input type=\"radio\" name=\"makeconfirmed\" class=\"accent-ext-wf1\" value=\"1\" ";
                // line 36
                if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 36, $this->source); })()), "make_confirmed", [], "any", false, false, false, 36) == "1")) {
                    yield "checked";
                }
                yield "> Make this subscriber confirmed immediately</label><br>
                                <label><input type=\"radio\" name=\"makeconfirmed\" class=\"accent-ext-wf1\" value=\"0\" ";
                // line 37
                if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 37, $this->source); })()), "make_confirmed", [], "any", false, false, false, 37) != "1")) {
                    yield "checked";
                }
                yield "> Send this subscriber a request for confirmation email</label>
                            </p>
                        </div>
                    ";
            }
            // line 41
            yield "
                    <div class=\"legacy-field-group inline-field\">
                        <label class=\"legacy-label\" for=\"email\">
                            ";
            // line 44
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strEmail", [], "any", true, true, false, 44)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 44, $this->source); })()), "strEmail", [], "any", false, false, false, 44), "Email")) : ("Email")), "html", null, true);
            yield " *
                        </label>
                        <input
                                id=\"email\"
                                name=\"email\"
                                type=\"email\"
                                class=\"legacy-input\"
                                value=\"";
            // line 51
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["form_data"] ?? null), "email", [], "any", true, true, false, 51)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 51, $this->source); })()), "email", [], "any", false, false, false, 51), "")) : ("")), "html", null, true);
            yield "\"
                                required
                                autocomplete=\"email\"
                        >
                    </div>

                    ";
            // line 57
            if ((($tmp = (isset($context["email_double_entry"]) || array_key_exists("email_double_entry", $context) ? $context["email_double_entry"] : (function () { throw new RuntimeError('Variable "email_double_entry" does not exist.', 57, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 58
                yield "                        <div class=\"legacy-field-group inline-field\">
                            <label class=\"legacy-label\" for=\"emailconfirm\">";
                // line 59
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strConfirmEmail", [], "any", true, true, false, 59)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 59, $this->source); })()), "strConfirmEmail", [], "any", false, false, false, 59), "Confirm your email address")) : ("Confirm your email address")), "html", null, true);
                yield " *</label>
                            <input id=\"emailconfirm\" name=\"emailconfirm\" type=\"email\" class=\"legacy-input\" value=\"";
                // line 60
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["form_data"] ?? null), "email_confirm", [], "any", true, true, false, 60)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 60, $this->source); })()), "email_confirm", [], "any", false, false, false, 60), "")) : ("")), "html", null, true);
                yield "\" required autocomplete=\"email\">
                        </div>
                    ";
            }
            // line 63
            yield "
                    ";
            // line 64
            if (((isset($context["html_choice"]) || array_key_exists("html_choice", $context) ? $context["html_choice"] : (function () { throw new RuntimeError('Variable "html_choice" does not exist.', 64, $this->source); })()) == "textonly")) {
                // line 65
                yield "                        <input type=\"hidden\" name=\"htmlemail\" value=\"0\">
                    ";
            } elseif ((            // line 66
(isset($context["html_choice"]) || array_key_exists("html_choice", $context) ? $context["html_choice"] : (function () { throw new RuntimeError('Variable "html_choice" does not exist.', 66, $this->source); })()) == "htmlonly")) {
                // line 67
                yield "                        <input type=\"hidden\" name=\"htmlemail\" value=\"1\">
                    ";
            } elseif ((            // line 68
(isset($context["html_choice"]) || array_key_exists("html_choice", $context) ? $context["html_choice"] : (function () { throw new RuntimeError('Variable "html_choice" does not exist.', 68, $this->source); })()) == "checkfortext")) {
                // line 69
                yield "                        <div class=\"legacy-field-group\">
                            <label><input type=\"checkbox\" name=\"textemail\" value=\"1\" ";
                // line 70
                if ( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 70, $this->source); })()), "htmlemail", [], "any", false, false, false, 70)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "checked";
                }
                yield "> ";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strPreferTextEmail", [], "any", true, true, false, 70)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 70, $this->source); })()), "strPreferTextEmail", [], "any", false, false, false, 70), "I would like to receive emails in text format")) : ("I would like to receive emails in text format")), "html", null, true);
                yield "</label>
                        </div>
                    ";
            } elseif (((            // line 72
(isset($context["html_choice"]) || array_key_exists("html_choice", $context) ? $context["html_choice"] : (function () { throw new RuntimeError('Variable "html_choice" does not exist.', 72, $this->source); })()) == "radiotext") || ((isset($context["html_choice"]) || array_key_exists("html_choice", $context) ? $context["html_choice"] : (function () { throw new RuntimeError('Variable "html_choice" does not exist.', 72, $this->source); })()) == "radiohtml"))) {
                // line 73
                yield "                        <div class=\"legacy-field-group  inline-field\">
                            <p class=\"legacy-label\">";
                // line 74
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strPreferredFormat", [], "any", true, true, false, 74)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 74, $this->source); })()), "strPreferredFormat", [], "any", false, false, false, 74), "Preferred format")) : ("Preferred format")), "html", null, true);
                yield "</p>
                            <label><input type=\"radio\" name=\"htmlemail\" class=\"accent-ext-wf1\" value=\"0\" ";
                // line 75
                if ( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 75, $this->source); })()), "htmlemail", [], "any", false, false, false, 75)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "checked";
                }
                yield "> ";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strText", [], "any", true, true, false, 75)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 75, $this->source); })()), "strText", [], "any", false, false, false, 75), "Text")) : ("Text")), "html", null, true);
                yield "</label>
                            <label><input type=\"radio\" name=\"htmlemail\" class=\"accent-ext-wf1\" value=\"1\" ";
                // line 76
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 76, $this->source); })()), "htmlemail", [], "any", false, false, false, 76)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "checked";
                }
                yield "> ";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strHTML", [], "any", true, true, false, 76)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 76, $this->source); })()), "strHTML", [], "any", false, false, false, 76), "HTML")) : ("HTML")), "html", null, true);
                yield "</label>
                        </div>
                    ";
            } else {
                // line 79
                yield "                        <div class=\"legacy-field-group  inline-field\">
                            <label><input type=\"checkbox\" name=\"htmlemail\" value=\"1\" ";
                // line 80
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 80, $this->source); })()), "htmlemail", [], "any", false, false, false, 80)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "checked";
                }
                yield "> ";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strPreferHTMLEmail", [], "any", true, true, false, 80)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 80, $this->source); })()), "strPreferHTMLEmail", [], "any", false, false, false, 80), "I would like to receive emails in HTML format")) : ("I would like to receive emails in HTML format")), "html", null, true);
                yield "</label>
                        </div>
                    ";
            }
            // line 83
            yield "
                    ";
            // line 84
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 84, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["attribute"]) {
                // line 85
                yield "                        ";
                $context["field"] = ("attribute" . CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "id", [], "any", false, false, false, 85));
                // line 86
                yield "                        ";
                $context["value"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form_data"] ?? null), "attributes", [], "any", false, true, false, 86), CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "id", [], "any", false, false, false, 86), [], "array", true, true, false, 86)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 86, $this->source); })()), "attributes", [], "any", false, false, false, 86), CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "id", [], "any", false, false, false, 86), [], "array", false, false, false, 86), ((CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "default_value", [], "any", true, true, false, 86)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "default_value", [], "any", false, false, false, 86), "")) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "default_value", [], "any", true, true, false, 86)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "default_value", [], "any", false, false, false, 86), "")) : (""))));
                // line 87
                yield "                        ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "type", [], "any", false, false, false, 87) == "checkbox")) {
                    // line 88
                    yield "                            <div class=\"legacy-field-group  checkbox-field\">
                                <label>
                                    <input type=\"checkbox\" id=\"";
                    // line 90
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 90, $this->source); })()), "html", null, true);
                    yield "\" name=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 90, $this->source); })()), "html", null, true);
                    yield "\" value=\"1\" ";
                    if ((($tmp = (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 90, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "checked";
                    }
                    yield ">
                                    <span class=\"";
                    // line 91
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("legacy-label") : (""));
                    yield "\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 91), "html", null, true);
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " *";
                    }
                    yield "</span>
                                </label>
                            </div>
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 94
$context["attribute"], "type", [], "any", false, false, false, 94) == "radio")) {
                    // line 95
                    yield "                            <div class=\"legacy-field-group  inline-field\">
                                <p class=\"";
                    // line 96
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 96)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("legacy-label") : (""));
                    yield "\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 96), "html", null, true);
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 96)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " *";
                    }
                    yield "</p>
                                ";
                    // line 97
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "options", [], "any", false, false, false, 97));
                    foreach ($context['_seq'] as $context["_key"] => $context["option"]) {
                        // line 98
                        yield "                                    <label><input type=\"radio\" name=\"";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 98, $this->source); })()), "html", null, true);
                        yield "\" class=\"accent-ext-wf1\" value=\"";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 98), "html", null, true);
                        yield "\" ";
                        if ((((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 98, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 98)) || ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 98, $this->source); })()) == (CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 98) . "")))) {
                            yield "checked";
                        }
                        yield "> ";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 98), "html", null, true);
                        yield "</label>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['option'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 100
                    yield "                            </div>
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 101
$context["attribute"], "type", [], "any", false, false, false, 101) == "select")) {
                    // line 102
                    yield "                            <div class=\"legacy-field-group  inline-field\">
                                <label class=\"";
                    // line 103
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 103)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("legacy-label") : (""));
                    yield "\" for=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 103, $this->source); })()), "html", null, true);
                    yield "\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 103), "html", null, true);
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 103)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " *";
                    }
                    yield "</label>
                                <select id=\"";
                    // line 104
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 104, $this->source); })()), "html", null, true);
                    yield "\" name=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 104, $this->source); })()), "html", null, true);
                    yield "\" class=\"legacy-input\">
                                    ";
                    // line 105
                    if ( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 105)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 106
                        yield "                                        <option value=\"\">--</option>
                                    ";
                    }
                    // line 108
                    yield "                                    ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "options", [], "any", false, false, false, 108));
                    foreach ($context['_seq'] as $context["_key"] => $context["option"]) {
                        // line 109
                        yield "                                        <option value=\"";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 109), "html", null, true);
                        yield "\" ";
                        if ((((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 109, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 109)) || ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 109, $this->source); })()) == (CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 109) . "")))) {
                            yield "selected";
                        }
                        yield ">";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 109), "html", null, true);
                        yield "</option>
                                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['option'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 111
                    yield "                                </select>
                            </div>
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 113
$context["attribute"], "type", [], "any", false, false, false, 113) == "checkboxgroup")) {
                    // line 114
                    yield "                            <div class=\"legacy-field-group checkbox-field\">
                                <p class=\"";
                    // line 115
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 115)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("legacy-label") : (""));
                    yield "\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 115), "html", null, true);
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 115)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " *";
                    }
                    yield "</p>
                                ";
                    // line 116
                    $context["selectedOptions"] = ((is_iterable((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 116, $this->source); })()))) ? ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 116, $this->source); })())) : ([]));
                    // line 117
                    yield "                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "options", [], "any", false, false, false, 117));
                    foreach ($context['_seq'] as $context["_key"] => $context["option"]) {
                        // line 118
                        yield "                                    <label><input type=\"checkbox\" class=\"legacy-input\" name=\"";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 118, $this->source); })()), "html", null, true);
                        yield "[]\" value=\"";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 118), "html", null, true);
                        yield "\" ";
                        if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["option"], "id", [], "any", false, false, false, 118), (isset($context["selectedOptions"]) || array_key_exists("selectedOptions", $context) ? $context["selectedOptions"] : (function () { throw new RuntimeError('Variable "selectedOptions" does not exist.', 118, $this->source); })()))) {
                            yield "checked";
                        }
                        yield "> ";
                        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 118), "html", null, true);
                        yield "</label>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['option'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 120
                    yield "                            </div>
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 121
$context["attribute"], "type", [], "any", false, false, false, 121) == "textarea")) {
                    // line 122
                    yield "                            <div class=\"legacy-field-group  inline-field\">
                                <label class=\"";
                    // line 123
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 123)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("legacy-label") : (""));
                    yield "\" for=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 123, $this->source); })()), "html", null, true);
                    yield "\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 123), "html", null, true);
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 123)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " *";
                    }
                    yield "</label>
                                <textarea id=\"";
                    // line 124
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 124, $this->source); })()), "html", null, true);
                    yield "\" name=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 124, $this->source); })()), "html", null, true);
                    yield "\" class=\"legacy-input\" rows=\"5\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 124, $this->source); })()), "html", null, true);
                    yield "</textarea>
                            </div>
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 126
$context["attribute"], "type", [], "any", false, false, false, 126) == "hidden")) {
                    // line 127
                    yield "                            <input type=\"hidden\" id=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 127, $this->source); })()), "html", null, true);
                    yield "\" name=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 127, $this->source); })()), "html", null, true);
                    yield "\" value=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 127, $this->source); })()), "html", null, true);
                    yield "\">
                        ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 128
$context["attribute"], "type", [], "any", false, false, false, 128) == "date")) {
                    // line 129
                    yield "                            <div class=\"legacy-field-group  inline-field\">
                                <label class=\"";
                    // line 130
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 130)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("legacy-label") : (""));
                    yield "\" for=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 130, $this->source); })()), "html", null, true);
                    yield "\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 130), "html", null, true);
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 130)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " *";
                    }
                    yield "</label>
                                <input id=\"";
                    // line 131
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 131, $this->source); })()), "html", null, true);
                    yield "\" name=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 131, $this->source); })()), "html", null, true);
                    yield "\" type=\"date\" class=\"legacy-input\" value=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 131, $this->source); })()), "html", null, true);
                    yield "\">
                            </div>
                        ";
                } else {
                    // line 134
                    yield "                            <div class=\"legacy-field-group  checkbox-field\">
                                <label class=\"";
                    // line 135
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 135)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("legacy-label") : (""));
                    yield "\" for=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 135, $this->source); })()), "html", null, true);
                    yield "\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 135), "html", null, true);
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "required", [], "any", false, false, false, 135)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " *";
                    }
                    yield "</label>
                                <input id=\"";
                    // line 136
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 136, $this->source); })()), "html", null, true);
                    yield "\" name=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["field"]) || array_key_exists("field", $context) ? $context["field"] : (function () { throw new RuntimeError('Variable "field" does not exist.', 136, $this->source); })()), "html", null, true);
                    yield "\" type=\"text\" class=\"legacy-input\" value=\"";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 136, $this->source); })()), "html", null, true);
                    yield "\">
                            </div>
                        ";
                }
                // line 139
                yield "                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['attribute'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 140
            yield "
                    <fieldset class=\"legacy-lists\">
                        <legend>";
            // line 142
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strPleaseSelect", [], "any", true, true, false, 142)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 142, $this->source); })()), "strPleaseSelect", [], "any", false, false, false, 142), "Please select the newsletters you want to sign up to")) : ("Please select the newsletters you want to sign up to")), "html", null, true);
            yield "</legend>
                        <div class=\"legacy-list-options\">
                            ";
            // line 144
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["lists"]) || array_key_exists("lists", $context) ? $context["lists"] : (function () { throw new RuntimeError('Variable "lists" does not exist.', 144, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["list"]) {
                // line 145
                yield "                                <label class=\"legacy-list-option\">
                                    <input type=\"checkbox\" name=\"lists[]\" value=\"";
                // line 146
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["list"], "id", [], "any", false, false, false, 146), "html", null, true);
                yield "\" ";
                if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["list"], "id", [], "any", false, false, false, 146), CoreExtension::getAttribute($this->env, $this->source, (isset($context["form_data"]) || array_key_exists("form_data", $context) ? $context["form_data"] : (function () { throw new RuntimeError('Variable "form_data" does not exist.', 146, $this->source); })()), "selected_lists", [], "any", false, false, false, 146))) {
                    yield "checked";
                }
                yield ">
                                    <span>
                                        <strong>";
                // line 148
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["list"], "name", [], "any", false, false, false, 148), "html", null, true);
                yield "</strong>
                                        ";
                // line 149
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["list"], "description", [], "any", false, false, false, 149)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<br><span>";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["list"], "description", [], "any", false, false, false, 149), "html", null, true);
                    yield "</span>";
                }
                // line 150
                yield "                                    </span>
                                </label>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['list'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 153
            yield "                        </div>
                    </fieldset>

                    <div class=\"legacy-hidden\">
                        <input type=\"text\" name=\"VerificationCodeX\" value=\"\">
                    </div>

                    <button type=\"submit\" class=\"legacy-button\">";
            // line 160
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "button", [], "array", true, true, false, 160)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 160, $this->source); })()), "button", [], "array", false, false, false, 160), ((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strSubmit", [], "any", true, true, false, 160)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 160, $this->source); })()), "strSubmit", [], "any", false, false, false, 160), "Subscribe")) : ("Subscribe")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strSubmit", [], "any", true, true, false, 160)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 160, $this->source); })()), "strSubmit", [], "any", false, false, false, 160), "Subscribe")) : ("Subscribe")))), "html", null, true);
            yield "</button>
                    ";
            // line 161
            if ((($tmp = (isset($context["show_unsubscribe_link"]) || array_key_exists("show_unsubscribe_link", $context) ? $context["show_unsubscribe_link"] : (function () { throw new RuntimeError('Variable "show_unsubscribe_link" does not exist.', 161, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 162
                yield "                        <a href=\"";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["unsubscribe_link"]) || array_key_exists("unsubscribe_link", $context) ? $context["unsubscribe_link"] : (function () { throw new RuntimeError('Variable "unsubscribe_link" does not exist.', 162, $this->source); })()), "html", null, true);
                yield "\">";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["language_texts"] ?? null), "strUnsubscribe", [], "any", true, true, false, 162)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["language_texts"]) || array_key_exists("language_texts", $context) ? $context["language_texts"] : (function () { throw new RuntimeError('Variable "language_texts" does not exist.', 162, $this->source); })()), "strUnsubscribe", [], "any", false, false, false, 162), "Unsubscribe")) : ("Unsubscribe")), "html", null, true);
                yield "</a>
                    ";
            }
            // line 164
            yield "                </form>
            ";
        }
        // line 166
        yield "        </section>
    </div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PhpListFrontend/public/subscribe.html.twig";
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
    public function getDebugInfo(): array
    {
        return array (  624 => 166,  620 => 164,  612 => 162,  610 => 161,  606 => 160,  597 => 153,  588 => 150,  582 => 149,  578 => 148,  569 => 146,  566 => 145,  562 => 144,  557 => 142,  553 => 140,  546 => 139,  536 => 136,  525 => 135,  522 => 134,  512 => 131,  501 => 130,  498 => 129,  496 => 128,  487 => 127,  485 => 126,  476 => 124,  465 => 123,  462 => 122,  460 => 121,  457 => 120,  439 => 118,  434 => 117,  432 => 116,  423 => 115,  420 => 114,  418 => 113,  414 => 111,  398 => 109,  393 => 108,  389 => 106,  387 => 105,  381 => 104,  370 => 103,  367 => 102,  365 => 101,  362 => 100,  344 => 98,  340 => 97,  331 => 96,  328 => 95,  326 => 94,  315 => 91,  305 => 90,  301 => 88,  298 => 87,  295 => 86,  292 => 85,  288 => 84,  285 => 83,  275 => 80,  272 => 79,  262 => 76,  254 => 75,  250 => 74,  247 => 73,  245 => 72,  236 => 70,  233 => 69,  231 => 68,  228 => 67,  226 => 66,  223 => 65,  221 => 64,  218 => 63,  212 => 60,  208 => 59,  205 => 58,  203 => 57,  194 => 51,  184 => 44,  179 => 41,  170 => 37,  164 => 36,  158 => 33,  153 => 31,  150 => 30,  148 => 29,  143 => 28,  139 => 26,  129 => 24,  125 => 23,  122 => 22,  120 => 21,  114 => 18,  110 => 16,  104 => 14,  102 => 13,  99 => 12,  93 => 10,  91 => 9,  86 => 6,  76 => 5,  59 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@PhpListFrontend/public/base.html.twig\x27 %}

{% block title %}{{ language_texts.strSubscribeTitle|default(\x27Subscribe\x27) }}{% endblock %}

{% block body %}
    <div class=\"legacy-page-shell\">
        <section class=\"legacy-card\">

            {% if success_html %}
                <div class=\"legacy-html-text\">{{ success_html|raw }}</div>
            {% else %}

                {% if data[\x27intro\x27] is defined and data[\x27intro\x27] is not empty %}
                    <div class=\"legacy-html-text\">{{ data[\x27intro\x27]|raw }}</div>
                {% endif %}

                <div class=\"legacy-required-note\">
                    * {{ language_texts.strRequired|default(\x27required fields are marked red\x27) }}
                </div>

                {% if form_errors is not empty %}
                    <div class=\"legacy-error-box\">
                        {% for error in form_errors %}
                            <p>{{ error }}</p>
                        {% endfor %}
                    </div>
                {% endif %}
                <form method=\"post\" action=\"{{ path(\x27public_subscribe\x27, {pageId: page_id}) }}\" class=\"legacy-form\" novalidate>
                    {% if admin is not null %}
                        <div class=\"adminmessage\">
                            <p><b>You are logged in as administrator ({{ admin.loginName }}) of this phpList system</b></p>
                            <p>You are therefore offered the following choice, which your subscribers will not see when they load this page.</p>
                            <p><a href=\"{{ admin_page_url }}\" class=\"button\">Go back to admin area</a></p>
                            <p>
                                <b>Please choose</b><br>
                                <label><input type=\"radio\" name=\"makeconfirmed\" class=\"accent-ext-wf1\" value=\"1\" {% if form_data.make_confirmed == \x271\x27 %}checked{% endif %}> Make this subscriber confirmed immediately</label><br>
                                <label><input type=\"radio\" name=\"makeconfirmed\" class=\"accent-ext-wf1\" value=\"0\" {% if form_data.make_confirmed != \x271\x27 %}checked{% endif %}> Send this subscriber a request for confirmation email</label>
                            </p>
                        </div>
                    {% endif %}

                    <div class=\"legacy-field-group inline-field\">
                        <label class=\"legacy-label\" for=\"email\">
                            {{ language_texts.strEmail|default(\x27Email\x27) }} *
                        </label>
                        <input
                                id=\"email\"
                                name=\"email\"
                                type=\"email\"
                                class=\"legacy-input\"
                                value=\"{{ form_data.email|default(\x27\x27) }}\"
                                required
                                autocomplete=\"email\"
                        >
                    </div>

                    {% if email_double_entry %}
                        <div class=\"legacy-field-group inline-field\">
                            <label class=\"legacy-label\" for=\"emailconfirm\">{{ language_texts.strConfirmEmail|default(\x27Confirm your email address\x27) }} *</label>
                            <input id=\"emailconfirm\" name=\"emailconfirm\" type=\"email\" class=\"legacy-input\" value=\"{{ form_data.email_confirm|default(\x27\x27) }}\" required autocomplete=\"email\">
                        </div>
                    {% endif %}

                    {% if html_choice == \x27textonly\x27 %}
                        <input type=\"hidden\" name=\"htmlemail\" value=\"0\">
                    {% elseif html_choice == \x27htmlonly\x27 %}
                        <input type=\"hidden\" name=\"htmlemail\" value=\"1\">
                    {% elseif html_choice == \x27checkfortext\x27 %}
                        <div class=\"legacy-field-group\">
                            <label><input type=\"checkbox\" name=\"textemail\" value=\"1\" {% if not form_data.htmlemail %}checked{% endif %}> {{ language_texts.strPreferTextEmail|default(\x27I would like to receive emails in text format\x27) }}</label>
                        </div>
                    {% elseif html_choice == \x27radiotext\x27 or html_choice == \x27radiohtml\x27 %}
                        <div class=\"legacy-field-group  inline-field\">
                            <p class=\"legacy-label\">{{ language_texts.strPreferredFormat|default(\x27Preferred format\x27) }}</p>
                            <label><input type=\"radio\" name=\"htmlemail\" class=\"accent-ext-wf1\" value=\"0\" {% if not form_data.htmlemail %}checked{% endif %}> {{ language_texts.strText|default(\x27Text\x27) }}</label>
                            <label><input type=\"radio\" name=\"htmlemail\" class=\"accent-ext-wf1\" value=\"1\" {% if form_data.htmlemail %}checked{% endif %}> {{ language_texts.strHTML|default(\x27HTML\x27) }}</label>
                        </div>
                    {% else %}
                        <div class=\"legacy-field-group  inline-field\">
                            <label><input type=\"checkbox\" name=\"htmlemail\" value=\"1\" {% if form_data.htmlemail %}checked{% endif %}> {{ language_texts.strPreferHTMLEmail|default(\x27I would like to receive emails in HTML format\x27) }}</label>
                        </div>
                    {% endif %}

                    {% for attribute in attributes %}
                        {% set field = \x27attribute\x27 ~ attribute.id %}
                        {% set value = form_data.attributes[attribute.id]|default(attribute.default_value|default(\x27\x27)) %}
                        {% if attribute.type == \x27checkbox\x27 %}
                            <div class=\"legacy-field-group  checkbox-field\">
                                <label>
                                    <input type=\"checkbox\" id=\"{{ field }}\" name=\"{{ field }}\" value=\"1\" {% if value %}checked{% endif %}>
                                    <span class=\"{{ attribute.required ? \x27legacy-label\x27 : \x27\x27 }}\">{{ attribute.name }}{% if attribute.required %} *{% endif %}</span>
                                </label>
                            </div>
                        {% elseif attribute.type == \x27radio\x27 %}
                            <div class=\"legacy-field-group  inline-field\">
                                <p class=\"{{ attribute.required ? \x27legacy-label\x27 : \x27\x27 }}\">{{ attribute.name }}{% if attribute.required %} *{% endif %}</p>
                                {% for option in attribute.options %}
                                    <label><input type=\"radio\" name=\"{{ field }}\" class=\"accent-ext-wf1\" value=\"{{ option.id }}\" {% if value == option.id or value == (option.id ~ \x27\x27) %}checked{% endif %}> {{ option.name }}</label>
                                {% endfor %}
                            </div>
                        {% elseif attribute.type == \x27select\x27 %}
                            <div class=\"legacy-field-group  inline-field\">
                                <label class=\"{{ attribute.required ? \x27legacy-label\x27 : \x27\x27 }}\" for=\"{{ field }}\">{{ attribute.name }}{% if attribute.required %} *{% endif %}</label>
                                <select id=\"{{ field }}\" name=\"{{ field }}\" class=\"legacy-input\">
                                    {% if not attribute.required %}
                                        <option value=\"\">--</option>
                                    {% endif %}
                                    {% for option in attribute.options %}
                                        <option value=\"{{ option.id }}\" {% if value == option.id or value ==  (option.id ~ \x27\x27) %}selected{% endif %}>{{ option.name }}</option>
                                    {% endfor %}
                                </select>
                            </div>
                        {% elseif attribute.type == \x27checkboxgroup\x27 %}
                            <div class=\"legacy-field-group checkbox-field\">
                                <p class=\"{{ attribute.required ? \x27legacy-label\x27 : \x27\x27 }}\">{{ attribute.name }}{% if attribute.required %} *{% endif %}</p>
                                {% set selectedOptions = value is iterable ? value : [] %}
                                {% for option in attribute.options %}
                                    <label><input type=\"checkbox\" class=\"legacy-input\" name=\"{{ field }}[]\" value=\"{{ option.id }}\" {% if option.id in selectedOptions %}checked{% endif %}> {{ option.name }}</label>
                                {% endfor %}
                            </div>
                        {% elseif attribute.type == \x27textarea\x27 %}
                            <div class=\"legacy-field-group  inline-field\">
                                <label class=\"{{ attribute.required ? \x27legacy-label\x27 : \x27\x27 }}\" for=\"{{ field }}\">{{ attribute.name }}{% if attribute.required %} *{% endif %}</label>
                                <textarea id=\"{{ field }}\" name=\"{{ field }}\" class=\"legacy-input\" rows=\"5\">{{ value }}</textarea>
                            </div>
                        {% elseif attribute.type == \x27hidden\x27 %}
                            <input type=\"hidden\" id=\"{{ field }}\" name=\"{{ field }}\" value=\"{{ value }}\">
                        {% elseif attribute.type == \x27date\x27 %}
                            <div class=\"legacy-field-group  inline-field\">
                                <label class=\"{{ attribute.required ? \x27legacy-label\x27 : \x27\x27 }}\" for=\"{{ field }}\">{{ attribute.name }}{% if attribute.required %} *{% endif %}</label>
                                <input id=\"{{ field }}\" name=\"{{ field }}\" type=\"date\" class=\"legacy-input\" value=\"{{ value }}\">
                            </div>
                        {% else %}
                            <div class=\"legacy-field-group  checkbox-field\">
                                <label class=\"{{ attribute.required ? \x27legacy-label\x27 : \x27\x27 }}\" for=\"{{ field }}\">{{ attribute.name }}{% if attribute.required %} *{% endif %}</label>
                                <input id=\"{{ field }}\" name=\"{{ field }}\" type=\"text\" class=\"legacy-input\" value=\"{{ value }}\">
                            </div>
                        {% endif %}
                    {% endfor %}

                    <fieldset class=\"legacy-lists\">
                        <legend>{{ language_texts.strPleaseSelect|default(\x27Please select the newsletters you want to sign up to\x27) }}</legend>
                        <div class=\"legacy-list-options\">
                            {% for list in lists %}
                                <label class=\"legacy-list-option\">
                                    <input type=\"checkbox\" name=\"lists[]\" value=\"{{ list.id }}\" {% if list.id in form_data.selected_lists %}checked{% endif %}>
                                    <span>
                                        <strong>{{ list.name }}</strong>
                                        {% if list.description %}<br><span>{{ list.description }}</span>{% endif %}
                                    </span>
                                </label>
                            {% endfor %}
                        </div>
                    </fieldset>

                    <div class=\"legacy-hidden\">
                        <input type=\"text\" name=\"VerificationCodeX\" value=\"\">
                    </div>

                    <button type=\"submit\" class=\"legacy-button\">{{ data[\x27button\x27]|default(language_texts.strSubmit|default(\x27Subscribe\x27)) }}</button>
                    {% if show_unsubscribe_link %}
                        <a href=\"{{ unsubscribe_link }}\">{{ language_texts.strUnsubscribe|default(\x27Unsubscribe\x27) }}</a>
                    {% endif %}
                </form>
            {% endif %}
        </section>
    </div>

{% endblock %}
", "@PhpListFrontend/public/subscribe.html.twig", "/home/runner/work/phplist3/phplist3/public_html/lists/base/vendor/phplist/web-frontend/templates/public/subscribe.html.twig");
    }
}
