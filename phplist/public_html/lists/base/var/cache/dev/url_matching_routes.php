<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/api/v2' => [[['_route' => 'empty_start_page', '_controller' => 'PhpList\\Core\\EmptyStartPageBundle\\Controller\\DefaultController::index'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/administrators/attributes' => [
            [['_route' => 'admin_attribute_definition_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::create'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'admin_attribute_definition_get_lists', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::getPaginated'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v2/administrators' => [
            [['_route' => 'admin_get_list', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::getAdministrators'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'admin_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::createAdministrator'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/password-reset/request' => [[['_route' => 'password_reset_request', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\PasswordResetController::requestPasswordReset'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/password-reset/validate' => [[['_route' => 'password_reset_validate', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\PasswordResetController::validateToken'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/password-reset/reset' => [[['_route' => 'password_reset_reset', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\PasswordResetController::resetPassword'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/sessions' => [[['_route' => 'session_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\SessionController::createSession'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/sessions/me' => [[['_route' => 'session_me', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\SessionController::getSessionUser'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/campaigns' => [[['_route' => 'analytics_campaign_statistics', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getCampaignStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/view-opens' => [[['_route' => 'analytics_view_opens_statistics', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getViewOpensStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/domains/top' => [[['_route' => 'analytics_top_domains', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getTopDomains'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/domains/confirmation' => [[['_route' => 'analytics_domain_confirmation_statistics', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getDomainConfirmationStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/local-parts/top' => [[['_route' => 'analytics_top_local_parts', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getTopLocalParts'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/dashboard' => [[['_route' => 'analytics_dashboard_statistics', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getDashboardStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/t/open.gif' => [[['_route' => 'tracks_user_message_open', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\MessageOpenTrackController::trackUserMessageView'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/bounces' => [[['_route' => 'bounce_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::list'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/bounces/by/campaign' => [[['_route' => 'bounce_get_by_campaign', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::getBounceCountsByCampaign'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/bounces/by/subscriber' => [[['_route' => 'bounce_get_by_subscriber', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::getBounceCountsBySubscriber'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/campaigns' => [[['_route' => 'campaign_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::getMessages'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/editor-uploads' => [
            [['_route' => 'editor_uploads_upload', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EditorUploadController::uploadAsset'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'editor_uploads_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EditorUploadController::listFiles'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v2/templates' => [[['_route' => 'template_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::getTemplates'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/templates/defaults' => [[['_route' => 'template_get_defaults', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::listDefaults'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/blacklist/add' => [[['_route' => 'blacklist_add', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::addEmailToBlacklist'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/subscribe-pages' => [
            [['_route' => 'subscribe_pages_get_all', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::getPages'], null, ['GET' => 0], null, true, false, null],
            [['_route' => 'subscribe_pages_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::createPage'], null, ['POST' => 0], null, true, false, null],
        ],
        '/api/v2/attributes' => [
            [['_route' => 'subscriber_attribute_definition_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::create'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'subscriber_attribute_definition_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::getPaginated'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v2/subscribers' => [
            [['_route' => 'subscriber_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::getSubscribers'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'subscriber_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::createSubscriber'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/subscribers/confirm' => [[['_route' => 'subscriber_confirm', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::setSubscriberAsConfirmed'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/subscribers/export' => [[['_route' => 'subscriber_export_csv', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberExportController::exportSubscribers'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/subscribers/import' => [[['_route' => 'subscriber_import_csv', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberImportController::importSubscribers'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/lists' => [
            [['_route' => 'subscriber_list_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::getLists'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'subscriber_list_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::createList'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/configs' => [
            [['_route' => 'config_get_list', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::list'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'config_create', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::create'], null, ['POST' => 0], null, false, false, null],
        ],
        '/analytics' => [[['_route' => 'analytics_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\AnalyticsController::index'], null, ['GET' => 0], null, true, false, null]],
        '/login' => [[['_route' => 'login', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::login'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/logout' => [[['_route' => 'logout', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::logout'], null, null, null, false, false, null]],
        '/admin-about' => [[['_route' => 'admin_about', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::about'], null, null, null, false, false, null]],
        '/bounces' => [[['_route' => 'bounce_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\BouncesController::index'], null, ['GET' => 0], null, true, false, null]],
        '/campaigns' => [[['_route' => 'campaign_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\CampaignsController::index'], null, ['GET' => 0], null, true, false, null]],
        '/campaigns/create' => [[['_route' => 'campaign_create', '_controller' => 'PhpList\\WebFrontend\\Controller\\CampaignsController::create'], null, ['GET' => 0], null, false, false, null]],
        '/' => [[['_route' => 'home', '_controller' => 'PhpList\\WebFrontend\\Controller\\DashboardController::index'], null, ['GET' => 0], null, false, false, null]],
        '/editor/upload' => [[['_route' => 'editor_upload', '_controller' => 'PhpList\\WebFrontend\\Controller\\EditorUploadController::upload'], null, ['POST' => 0], null, false, false, null]],
        '/editor/assets' => [[['_route' => 'editor_assets', '_controller' => 'PhpList\\WebFrontend\\Controller\\EditorUploadController::assets'], null, ['GET' => 0], null, false, false, null]],
        '/_internal/languages' => [[['_route' => 'internal_languages', '_controller' => 'PhpList\\WebFrontend\\Controller\\InternalController::languages'], null, ['GET' => 0], null, false, false, null]],
        '/lists' => [[['_route' => 'list_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\ListsController::index'], null, ['GET' => 0], null, true, false, null]],
        '/public' => [[['_route' => 'public_pages', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicPagesController::index'], null, ['GET' => 0], null, true, false, null]],
        '/public/create' => [[['_route' => 'public_create', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicPagesController::create'], null, ['GET' => 0], null, false, false, null]],
        '/settings' => [[['_route' => 'setting_settings', '_controller' => 'PhpList\\WebFrontend\\Controller\\SettingsController::index'], null, ['GET' => 0], null, true, false, null]],
        '/subscribers' => [[['_route' => 'subscriber_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\SubscribersController::index'], null, ['GET' => 0], null, true, false, null]],
        '/subscribers/export' => [[['_route' => 'subscriber_export', '_controller' => 'PhpList\\WebFrontend\\Controller\\SubscribersController::export'], null, ['GET' => 0], null, false, false, null]],
        '/templates' => [[['_route' => 'template_templates', '_controller' => 'PhpList\\WebFrontend\\Controller\\TemplatesController::index'], null, ['GET' => 0], null, true, false, null]],
        '/templates/create' => [[['_route' => 'template_create', '_controller' => 'PhpList\\WebFrontend\\Controller\\TemplatesController::create'], null, ['GET' => 0], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/api/v2/(?'
                    .'|a(?'
                        .'|dministrators/(?'
                            .'|attributes/(\\d+)(?'
                                .'|(*:58)'
                            .')'
                            .'|(\\d+)/attributes/(\\d+)(?'
                                .'|(*:91)'
                            .')'
                            .'|(\\d+)/attributes(*:115)'
                            .'|([^/]++)/attributes/([^/]++)(*:151)'
                            .'|(\\d+)(?'
                                .'|(*:167)'
                            .')'
                        .')'
                        .'|tt(?'
                            .'|achments/download/(\\d+)(*:205)'
                            .'|ributes/(\\d+)(?'
                                .'|(*:229)'
                            .')'
                        .')'
                    .')'
                    .'|s(?'
                        .'|essions/(\\d+)(*:257)'
                        .'|ubscribe(?'
                            .'|\\-pages/(\\d+)(?'
                                .'|(*:292)'
                            .')'
                            .'|rs/(?'
                                .'|(\\d+)/attributes/(\\d+)(?'
                                    .'|(*:332)'
                                .')'
                                .'|(\\d+)/attributes(*:357)'
                                .'|(\\d+)/attributes/(\\d+)(*:387)'
                                .'|(\\d+)(?'
                                    .'|(*:403)'
                                .')'
                                .'|(\\d+)/history(*:425)'
                                .'|(\\d+)(*:438)'
                                .'|(\\d+)/reset\\-bounce\\-count(*:472)'
                            .')'
                        .')'
                    .')'
                    .'|b(?'
                        .'|ounces/(?'
                            .'|([^/]++)(*:505)'
                            .'|regex(?'
                                .'|(*:521)'
                                .'|/([^/]++)(?'
                                    .'|(*:541)'
                                .')'
                                .'|(*:550)'
                            .')'
                        .')'
                        .'|lacklist/(?'
                            .'|check/([^/]++)(*:586)'
                            .'|remove/([^/]++)(*:609)'
                            .'|info/([^/]++)(*:630)'
                        .')'
                    .')'
                    .'|c(?'
                        .'|ampaigns/(?'
                            .'|(\\d+)/copy(*:666)'
                            .'|(\\d+)/status(*:686)'
                            .'|(\\d+)/send(*:704)'
                            .'|(\\d+)/resend(*:724)'
                            .'|(\\d+)/test\\-send(*:748)'
                            .'|(\\d+)(?'
                                .'|(*:764)'
                            .')'
                        .')'
                        .'|onfigs/([A-Za-z0-9_.:-]+)(?'
                            .'|(*:802)'
                        .')'
                    .')'
                    .'|e(?'
                        .'|ditor\\-uploads/([^/]++)(*:839)'
                        .'|mail\\-forward/(\\d+)(*:866)'
                    .')'
                    .'|list(?'
                        .'|\\-messages/(?'
                            .'|message/(?'
                                .'|(\\d+)/lists(*:918)'
                                .'|(\\d+)/list/(\\d+)(?'
                                    .'|(*:945)'
                                .')'
                                .'|(\\d+)/lists(*:965)'
                                .'|(\\d+)/list/(\\d+)/check(*:995)'
                            .')'
                            .'|list/(\\d+)/messages(*:1023)'
                        .')'
                        .'|s/(?'
                            .'|(\\d+)/subscribers(*:1055)'
                            .'|(\\d+)/subscribers/count(*:1087)'
                            .'|(\\d+)(?'
                                .'|(*:1104)'
                            .')'
                            .'|(\\d+)/subscribers(?'
                                .'|(*:1134)'
                            .')'
                        .')'
                    .')'
                    .'|templates/(?'
                        .'|defaults/([^/]++)(*:1176)'
                        .'|(\\d+)(*:1190)'
                        .'|([^/]++)(*:1207)'
                        .'|(\\d+)(*:1221)'
                    .')'
                    .'|public/subscribe\\-pages/(?'
                        .'|(\\d+)(*:1263)'
                        .'|([^/]++)(?'
                            .'|(*:1283)'
                        .')'
                    .')'
                .')'
                .'|/campaigns/([^/]++)/edit(*:1319)'
                .'|/lists/([^/]++)/subscribers(*:1355)'
                .'|/public/([^/]++)/edit(*:1385)'
                .'|/unsubscribe/(?'
                    .'|(\\d+)(*:1415)'
                    .'|images/([A-Za-z0-9._-]+)(*:1448)'
                .')'
                .'|/subscribe/(?'
                    .'|images/([A-Za-z0-9._-]+)(*:1496)'
                    .'|styles/([A-Za-z0-9._-]+)(*:1529)'
                    .'|(\\d+)(*:1543)'
                .')'
                .'|/templates/([^/]++)/edit(*:1577)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        58 => [
            [['_route' => 'admin_attribute_definition_update', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::update'], ['definitionId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'admin_attribute_definition_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::delete'], ['definitionId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'admin_attribute_definition_get_one', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::getAttributeDefinition'], ['definitionId'], ['GET' => 0], null, false, true, null],
        ],
        91 => [
            [['_route' => 'admin_attribute_value_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::createOrUpdate'], ['adminId', 'definitionId'], ['POST' => 0, 'PUT' => 1], null, false, true, null],
            [['_route' => 'admin_attribute_value_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::delete'], ['adminId', 'definitionId'], ['DELETE' => 0], null, false, true, null],
        ],
        115 => [[['_route' => 'admin_attribute_value_get_list', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::getPaginated'], ['adminId'], ['GET' => 0], null, false, false, null]],
        151 => [[['_route' => 'admin_attribute_value_get_one', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::getAttributeDefinition'], ['adminId', 'definitionId'], ['GET' => 0], null, false, true, null]],
        167 => [
            [['_route' => 'admin_get_one', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::getAdministrator'], ['adminId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'admin_update', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::updateAdministrator'], ['adminId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'admin_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::deleteAdministrator'], ['adminId'], ['DELETE' => 0], null, false, true, null],
        ],
        205 => [[['_route' => 'attachments_download', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\AttachmentController::download'], ['id'], ['GET' => 0], null, false, true, null]],
        229 => [
            [['_route' => 'subscriber_attribute_definition_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::update'], ['definitionId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'subscriber_attribute_definition_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::delete'], ['definitionId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'subscriber_attribute_definition_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::getAttributeDefinition'], ['definitionId'], ['GET' => 0], null, false, true, null],
        ],
        257 => [[['_route' => 'session_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\SessionController::deleteSession'], ['sessionId'], ['DELETE' => 0], null, false, true, null]],
        292 => [
            [['_route' => 'subscribe_pages_get', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::getPage'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'subscribe_pages_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::updatePage'], ['id'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'subscribe_pages_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::deletePage'], ['id'], ['DELETE' => 0], null, false, true, null],
        ],
        332 => [
            [['_route' => 'subscriber_attribute_value_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::createOrUpdate'], ['subscriberId', 'definitionId'], ['POST' => 0, 'PUT' => 1], null, false, true, null],
            [['_route' => 'subscriber_attribute_value_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::delete'], ['subscriberId', 'definitionId'], ['DELETE' => 0], null, false, true, null],
        ],
        357 => [[['_route' => 'subscriber_attribute_value_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::getPaginated'], ['subscriberId'], ['GET' => 0], null, false, false, null]],
        387 => [[['_route' => 'subscriber_attribute_value_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::getAttributeDefinition'], ['subscriberId', 'definitionId'], ['GET' => 0], null, false, true, null]],
        403 => [
            [['_route' => 'subscriber_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::updateSubscriber'], ['subscriberId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'subscriber_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::getSubscriber'], ['subscriberId'], ['GET' => 0], null, false, true, null],
        ],
        425 => [[['_route' => 'subscriber_history', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::getSubscriberHistory'], ['subscriberId'], ['GET' => 0], null, false, false, null]],
        438 => [[['_route' => 'subscriber_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::deleteSubscriber'], ['subscriberId'], ['DELETE' => 0], null, false, true, null]],
        472 => [[['_route' => 'subscriber_reset_bounce_count', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::resetBounceCount'], ['subscriberId'], ['POST' => 0], null, false, false, null]],
        505 => [[['_route' => 'bounce_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::delete'], ['bounceId'], ['DELETE' => 0], null, false, true, null]],
        521 => [[['_route' => 'bounce_regex_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::list'], [], ['GET' => 0], null, false, false, null]],
        541 => [
            [['_route' => 'bounce_regex_get_one', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::getOne'], ['ruleId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'bounce_regex_update', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::update'], ['ruleId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'bounce_regex_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::delete'], ['ruleId'], ['DELETE' => 0], null, false, true, null],
        ],
        550 => [[['_route' => 'bounce_regex_create', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::create'], [], ['POST' => 0], null, false, false, null]],
        586 => [[['_route' => 'blacklist_check', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::checkEmailBlacklisted'], ['email'], ['GET' => 0], null, false, true, null]],
        609 => [[['_route' => 'blacklist_remove', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::removeEmailFromBlacklist'], ['email'], ['DELETE' => 0], null, false, true, null]],
        630 => [[['_route' => 'blacklist_info', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::getBlacklistInfo'], ['email'], ['GET' => 0], null, false, true, null]],
        666 => [[['_route' => 'campaign_copy_campaign', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::copyMessage'], ['messageId'], ['POST' => 0], null, false, false, null]],
        686 => [[['_route' => 'campaign_update_status', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::updateMessageStatus'], ['messageId'], ['PATCH' => 0], null, false, false, null]],
        704 => [[['_route' => 'campaign_send_campaign', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::sendMessage'], ['messageId'], ['POST' => 0], null, false, false, null]],
        724 => [[['_route' => 'campaign_resend_campaign', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::resendMessageToLists'], ['messageId'], ['POST' => 0], null, false, false, null]],
        748 => [[['_route' => 'campaign_test_send_campaign', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::testSendMessage'], ['messageId'], ['POST' => 0], null, false, false, null]],
        764 => [
            [['_route' => 'campaign_get_one', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::getMessage'], ['messageId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'campaign_update', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::updateMessage'], ['messageId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'campaign_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::deleteMessage'], ['messageId'], ['DELETE' => 0], null, false, true, null],
        ],
        802 => [
            [['_route' => 'config_get_one', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::getOne'], ['key'], ['GET' => 0], null, false, true, null],
            [['_route' => 'config_update', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::update'], ['key'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'config_delete', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::delete'], ['key'], ['DELETE' => 0], null, false, true, null],
        ],
        839 => [[['_route' => 'editor_uploads_get_file', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EditorUploadController::getFile'], ['filename'], ['GET' => 0], null, false, true, null]],
        866 => [[['_route' => 'email_forward_forward', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EmailForwardController::forwardMessage'], ['messageId'], ['POST' => 0], null, false, true, null]],
        918 => [[['_route' => 'list_message_get_lists_by_message', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::getListsByMessage'], ['messageId'], ['GET' => 0], null, false, false, null]],
        945 => [
            [['_route' => 'list_message_associate', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::associateMessageWithList'], ['messageId', 'listId'], ['POST' => 0], null, false, true, null],
            [['_route' => 'list_message_disassociate', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::disassociateMessageFromList'], ['messageId', 'listId'], ['DELETE' => 0], null, false, true, null],
        ],
        965 => [[['_route' => 'list_message_remove_all_lists', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::removeAllListAssociationsForMessage'], ['messageId'], ['DELETE' => 0], null, false, false, null]],
        995 => [[['_route' => 'list_message_check_association', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::checkAssociation'], ['messageId', 'listId'], ['GET' => 0], null, false, false, null]],
        1023 => [[['_route' => 'list_message_get_messages_by_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::getMessagesByList'], ['listId'], ['GET' => 0], null, false, false, null]],
        1055 => [[['_route' => 'list_members_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\ListMembersController::getListMembers'], ['listId'], ['GET' => 0], null, false, false, null]],
        1087 => [[['_route' => 'list_members_get_count', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\ListMembersController::getSubscribersCount'], ['listId'], ['GET' => 0], null, false, false, null]],
        1104 => [
            [['_route' => 'subscriber_list_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::getList'], ['listId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'subscriber_list_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::deleteList'], ['listId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'subscriber_list_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::updateList'], ['listId'], ['PUT' => 0], null, false, true, null],
        ],
        1134 => [
            [['_route' => 'subscription_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriptionController::createSubscription'], ['listId'], ['POST' => 0], null, false, false, null],
            [['_route' => 'subscription_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriptionController::deleteSubscriptions'], ['listId'], ['DELETE' => 0], null, false, false, null],
        ],
        1176 => [[['_route' => 'template_create_default', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::createDefaultTemplate'], ['key'], ['POST' => 0], null, false, true, null]],
        1190 => [[['_route' => 'template_get_one', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::getTemplate'], ['templateId'], ['GET' => 0], null, false, true, null]],
        1207 => [[['_route' => 'template_update', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::updateTemplates'], ['templateId'], ['PUT' => 0], null, false, true, null]],
        1221 => [[['_route' => 'template_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::delete'], ['templateId'], ['DELETE' => 0], null, false, true, null]],
        1263 => [[['_route' => 'subscribe_pages_get_public', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePagePublicController::getPublicPage'], ['pageId'], ['GET' => 0], null, false, true, null]],
        1283 => [
            [['_route' => 'subscribe_pages_subscribe', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePagePublicController::subscribe'], ['pageId'], ['POST' => 0], null, false, true, null],
            [['_route' => 'subscribe_pages_unsubscribe', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePagePublicController::unsubscribe'], ['pageId'], ['DELETE' => 0], null, false, true, null],
        ],
        1319 => [[['_route' => 'campaign_edit', '_controller' => 'PhpList\\WebFrontend\\Controller\\CampaignsController::edit'], ['campaignId'], ['GET' => 0], null, false, false, null]],
        1355 => [[['_route' => 'list_list_subscribers', '_controller' => 'PhpList\\WebFrontend\\Controller\\ListsController::view'], ['listId'], ['GET' => 0], null, false, false, null]],
        1385 => [[['_route' => 'public_edit', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicPagesController::edit'], ['pageId'], ['GET' => 0], null, false, false, null]],
        1415 => [[['_route' => 'public_unsubscribe', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::unsubscribe'], ['pageId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1448 => [[['_route' => 'public_unsub_images', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::getImages'], ['fileName'], null, null, false, true, null]],
        1496 => [[['_route' => 'public_sub_images', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::getImages'], ['fileName'], null, null, false, true, null]],
        1529 => [[['_route' => 'public_sub_styles', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::getImages'], ['fileName'], null, null, false, true, null]],
        1543 => [[['_route' => 'public_subscribe', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::subscribe'], ['pageId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1577 => [
            [['_route' => 'template_edit', '_controller' => 'PhpList\\WebFrontend\\Controller\\TemplatesController::edit'], ['templateId'], ['GET' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
