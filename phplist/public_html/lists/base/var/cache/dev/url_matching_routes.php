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
            [['_route' => 'api_admin_attribute_definition_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::create'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_admin_attribute_definition_get_lists', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::getPaginated'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v2/notifications' => [[['_route' => 'api_admin_notification_list', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminNotificationController::list'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/administrators' => [
            [['_route' => 'api_admin_get_list', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::getAdministrators'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_admin_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::createAdministrator'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/password-reset/request' => [[['_route' => 'api_password_reset_request', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\PasswordResetController::requestPasswordReset'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/password-reset/validate' => [[['_route' => 'api_password_reset_validate', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\PasswordResetController::validateToken'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/password-reset/reset' => [[['_route' => 'api_password_reset_reset', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\PasswordResetController::resetPassword'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/sessions' => [[['_route' => 'api_session_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\SessionController::createSession'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/sessions/me' => [[['_route' => 'api_session_me', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\SessionController::getSessionUser'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/campaigns' => [[['_route' => 'api_analytics_campaign_statistics', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getCampaignStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/view-opens' => [[['_route' => 'api_analytics_view_opens_statistics', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getViewOpensStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/domains/top' => [[['_route' => 'api_analytics_top_domains', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getTopDomains'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/domains/confirmation' => [[['_route' => 'api_analytics_domain_confirmation_statistics', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getDomainConfirmationStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/local-parts/top' => [[['_route' => 'api_analytics_top_local_parts', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getTopLocalParts'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/dashboard/summary' => [[['_route' => 'api_analytics_dashboard_summary', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getDashboardSummary'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/dashboard/recent-campaigns' => [[['_route' => 'api_analytics_dashboard_recent_campaigns', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getRecentCampaignsStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/analytics/dashboard/performance' => [[['_route' => 'api_analytics_dashboard_performance', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\AnalyticsController::getCampaignPerformanceStatistics'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/lt' => [[['_route' => 'api_link_track', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\LinkTrackController::trackLinkClick'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/t/open.gif' => [[['_route' => 'api_tracks_user_message_open', '_controller' => 'PhpList\\RestBundle\\Statistics\\Controller\\MessageOpenTrackController::trackUserMessageView'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/bounces' => [[['_route' => 'api_bounce_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::list'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/bounces/by/campaign' => [[['_route' => 'api_bounce_get_by_campaign', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::getBounceCountsByCampaign'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/bounces/by/subscriber' => [[['_route' => 'api_bounce_get_by_subscriber', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::getBounceCountsBySubscriber'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/campaigns' => [
            [['_route' => 'api_campaign_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::getMessages'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_campaign_create', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::createMessage'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/campaigns/stuck' => [[['_route' => 'api_campaign_get_stuck', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::getStuckCampaigns'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/editor-uploads' => [
            [['_route' => 'api_editor_uploads_upload', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EditorUploadController::uploadAsset'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_editor_uploads_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EditorUploadController::listFiles'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v2/templates' => [
            [['_route' => 'api_template_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::getTemplates'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_template_create', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::createTemplates'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/templates/defaults' => [[['_route' => 'api_template_get_defaults', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::listDefaults'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/blacklist/add' => [[['_route' => 'api_blacklist_add', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::addEmailToBlacklist'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/subscribe-pages' => [
            [['_route' => 'api_subscribe_pages_get_all', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::getPages'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_subscribe_pages_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::createPage'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/attributes' => [
            [['_route' => 'api_subscriber_attribute_definition_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::create'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_subscriber_attribute_definition_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::getPaginated'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v2/subscribers' => [
            [['_route' => 'api_subscriber_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::getSubscribers'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_subscriber_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::createSubscriber'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/subscribers/confirm' => [[['_route' => 'api_subscriber_confirm', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::setSubscriberAsConfirmed'], null, ['GET' => 0], null, false, false, null]],
        '/api/v2/subscribers/export' => [[['_route' => 'api_subscriber_export_csv', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberExportController::exportSubscribers'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/subscribers/import' => [[['_route' => 'api_subscriber_import_csv', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberImportController::importSubscribers'], null, ['POST' => 0], null, false, false, null]],
        '/api/v2/lists' => [
            [['_route' => 'api_subscriber_list_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::getLists'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_subscriber_list_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::createList'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v2/configs' => [
            [['_route' => 'api_config_get_list', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::list'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_config_create', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::create'], null, ['POST' => 0], null, false, false, null],
        ],
        '/analytics' => [[['_route' => 'analytics_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\AnalyticsController::index'], null, ['GET' => 0], null, true, false, null]],
        '/login' => [[['_route' => 'login', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::login'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/forgot-password' => [[['_route' => 'forgot_password', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::forgotPassword'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/reset-password' => [[['_route' => 'reset_password', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::resetPassword'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/logout' => [[['_route' => 'logout', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::logout'], null, ['POST' => 0], null, false, false, null]],
        '/admin-about' => [[['_route' => 'admin_about', '_controller' => 'PhpList\\WebFrontend\\Controller\\AuthController::about'], null, null, null, false, false, null]],
        '/bounces' => [[['_route' => 'bounce_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\BouncesController::index'], null, ['GET' => 0], null, true, false, null]],
        '/campaigns' => [[['_route' => 'campaign_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\CampaignsController::index'], null, ['GET' => 0], null, true, false, null]],
        '/campaigns/create' => [[['_route' => 'campaign_create', '_controller' => 'PhpList\\WebFrontend\\Controller\\CampaignsController::create'], null, ['GET' => 0], null, false, false, null]],
        '/campaigns/stuck' => [[['_route' => 'campaign_stuck', '_controller' => 'PhpList\\WebFrontend\\Controller\\CampaignsController::stuck'], null, ['GET' => 0], null, false, false, null]],
        '/' => [[['_route' => 'home', '_controller' => 'PhpList\\WebFrontend\\Controller\\DashboardController::index'], null, ['GET' => 0], null, false, false, null]],
        '/dashboard/community-news' => [[['_route' => 'dashboard_community_news', '_controller' => 'PhpList\\WebFrontend\\Controller\\DashboardController::communityNews'], null, ['GET' => 0], null, false, false, null]],
        '/editor/upload' => [[['_route' => 'editor_upload', '_controller' => 'PhpList\\WebFrontend\\Controller\\EditorUploadController::upload'], null, ['POST' => 0], null, false, false, null]],
        '/editor/assets' => [[['_route' => 'editor_assets', '_controller' => 'PhpList\\WebFrontend\\Controller\\EditorUploadController::assets'], null, ['GET' => 0], null, false, false, null]],
        '/_internal/languages' => [[['_route' => 'internal_languages', '_controller' => 'PhpList\\WebFrontend\\Controller\\InternalController::languages'], null, ['GET' => 0], null, false, false, null]],
        '/lists' => [[['_route' => 'list_list', '_controller' => 'PhpList\\WebFrontend\\Controller\\ListsController::index'], null, ['GET' => 0], null, true, false, null]],
        '/locale' => [[['_route' => 'set_locale', '_controller' => 'PhpList\\WebFrontend\\Controller\\LocaleController::set'], null, ['POST' => 0], null, false, false, null]],
        '/admin-notifications' => [[['_route' => 'admin_notifications', '_controller' => 'PhpList\\WebFrontend\\Controller\\NotificationsController::index'], null, ['GET' => 0], null, false, false, null]],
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
                            .'|(\\d+)/resume(*:686)'
                            .'|(\\d+)/status(*:706)'
                            .'|(\\d+)/send(*:724)'
                            .'|(\\d+)/resend(*:744)'
                            .'|(\\d+)/test\\-send(*:768)'
                            .'|(\\d+)(?'
                                .'|(*:784)'
                            .')'
                            .'|(\\d+)/message\\-data(*:812)'
                        .')'
                        .'|onfigs/([A-Za-z0-9_.:-]+)(?'
                            .'|(*:849)'
                        .')'
                    .')'
                    .'|e(?'
                        .'|ditor\\-uploads/([^/]++)(*:886)'
                        .'|mail\\-forward/(\\d+)(*:913)'
                    .')'
                    .'|list(?'
                        .'|\\-messages/(?'
                            .'|message/(?'
                                .'|(\\d+)/lists(*:965)'
                                .'|(\\d+)/list/(\\d+)(?'
                                    .'|(*:992)'
                                .')'
                                .'|(\\d+)/lists(*:1012)'
                                .'|(\\d+)/list/(\\d+)/check(*:1043)'
                            .')'
                            .'|list/(\\d+)/messages(*:1072)'
                        .')'
                        .'|s/(?'
                            .'|(\\d+)/subscribers(*:1104)'
                            .'|(\\d+)/subscribers/count(*:1136)'
                            .'|(\\d+)(?'
                                .'|(*:1153)'
                            .')'
                            .'|(\\d+)/subscribers(?'
                                .'|(*:1183)'
                            .')'
                        .')'
                    .')'
                    .'|templates/(?'
                        .'|defaults/([^/]++)(*:1225)'
                        .'|(\\d+)(*:1239)'
                        .'|([^/]++)(*:1256)'
                        .'|(\\d+)(*:1270)'
                    .')'
                    .'|public/subscribe\\-pages/(?'
                        .'|(\\d+)(*:1312)'
                        .'|([^/]++)(?'
                            .'|(*:1332)'
                        .')'
                    .')'
                .')'
                .'|/campaigns/([^/]++)/edit(*:1368)'
                .'|/lists/([^/]++)/subscribers(*:1404)'
                .'|/public/([^/]++)/edit(*:1434)'
                .'|/unsubscribe/(?'
                    .'|(\\d+)(*:1464)'
                    .'|images/([A-Za-z0-9._-]+)(*:1497)'
                .')'
                .'|/subscribe/(?'
                    .'|images/([A-Za-z0-9._-]+)(*:1545)'
                    .'|styles/([A-Za-z0-9._-]+)(*:1578)'
                    .'|(\\d+)(*:1592)'
                .')'
                .'|/t(?'
                    .'|emplates/([^/]++)/edit(*:1629)'
                    .'|ranslations/([A-Za-z_]+)\\.json(*:1668)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        58 => [
            [['_route' => 'api_admin_attribute_definition_update', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::update'], ['definitionId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_admin_attribute_definition_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::delete'], ['definitionId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_admin_attribute_definition_get_one', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeDefinitionController::getAttributeDefinition'], ['definitionId'], ['GET' => 0], null, false, true, null],
        ],
        91 => [
            [['_route' => 'api_admin_attribute_value_create', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::createOrUpdate'], ['adminId', 'definitionId'], ['POST' => 0, 'PUT' => 1], null, false, true, null],
            [['_route' => 'api_admin_attribute_value_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::delete'], ['adminId', 'definitionId'], ['DELETE' => 0], null, false, true, null],
        ],
        115 => [[['_route' => 'api_admin_attribute_value_get_list', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::getPaginated'], ['adminId'], ['GET' => 0], null, false, false, null]],
        151 => [[['_route' => 'api_admin_attribute_value_get_one', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdminAttributeValueController::getAttributeDefinition'], ['adminId', 'definitionId'], ['GET' => 0], null, false, true, null]],
        167 => [
            [['_route' => 'api_admin_get_one', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::getAdministrator'], ['adminId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_admin_update', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::updateAdministrator'], ['adminId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_admin_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\AdministratorController::deleteAdministrator'], ['adminId'], ['DELETE' => 0], null, false, true, null],
        ],
        205 => [[['_route' => 'api_attachments_download', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\AttachmentController::download'], ['id'], ['GET' => 0], null, false, true, null]],
        229 => [
            [['_route' => 'api_subscriber_attribute_definition_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::update'], ['definitionId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_subscriber_attribute_definition_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::delete'], ['definitionId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_subscriber_attribute_definition_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeDefinitionController::getAttributeDefinition'], ['definitionId'], ['GET' => 0], null, false, true, null],
        ],
        257 => [[['_route' => 'api_session_delete', '_controller' => 'PhpList\\RestBundle\\Identity\\Controller\\SessionController::deleteSession'], ['sessionId'], ['DELETE' => 0], null, false, true, null]],
        292 => [
            [['_route' => 'api_subscribe_pages_get', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::getPage'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_subscribe_pages_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::updatePage'], ['id'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_subscribe_pages_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePageController::deletePage'], ['id'], ['DELETE' => 0], null, false, true, null],
        ],
        332 => [
            [['_route' => 'api_subscriber_attribute_value_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::createOrUpdate'], ['subscriberId', 'definitionId'], ['POST' => 0, 'PUT' => 1], null, false, true, null],
            [['_route' => 'api_subscriber_attribute_value_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::delete'], ['subscriberId', 'definitionId'], ['DELETE' => 0], null, false, true, null],
        ],
        357 => [[['_route' => 'api_subscriber_attribute_value_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::getPaginated'], ['subscriberId'], ['GET' => 0], null, false, false, null]],
        387 => [[['_route' => 'api_subscriber_attribute_value_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberAttributeValueController::getAttributeDefinition'], ['subscriberId', 'definitionId'], ['GET' => 0], null, false, true, null]],
        403 => [
            [['_route' => 'api_subscriber_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::updateSubscriber'], ['subscriberId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_subscriber_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::getSubscriber'], ['subscriberId'], ['GET' => 0], null, false, true, null],
        ],
        425 => [[['_route' => 'api_subscriber_history', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::getSubscriberHistory'], ['subscriberId'], ['GET' => 0], null, false, false, null]],
        438 => [[['_route' => 'api_subscriber_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::deleteSubscriber'], ['subscriberId'], ['DELETE' => 0], null, false, true, null]],
        472 => [[['_route' => 'api_subscriber_reset_bounce_count', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberController::resetBounceCount'], ['subscriberId'], ['POST' => 0], null, false, false, null]],
        505 => [[['_route' => 'api_bounce_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceController::delete'], ['bounceId'], ['DELETE' => 0], null, false, true, null]],
        521 => [[['_route' => 'api_bounce_regex_get_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::list'], [], ['GET' => 0], null, false, false, null]],
        541 => [
            [['_route' => 'api_bounce_regex_get_one', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::getOne'], ['ruleId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_bounce_regex_update', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::update'], ['ruleId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_bounce_regex_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::delete'], ['ruleId'], ['DELETE' => 0], null, false, true, null],
        ],
        550 => [[['_route' => 'api_bounce_regex_create', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\BounceRegexController::create'], [], ['POST' => 0], null, false, false, null]],
        586 => [[['_route' => 'api_blacklist_check', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::checkEmailBlacklisted'], ['email'], ['GET' => 0], null, false, true, null]],
        609 => [[['_route' => 'api_blacklist_remove', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::removeEmailFromBlacklist'], ['email'], ['DELETE' => 0], null, false, true, null]],
        630 => [[['_route' => 'api_blacklist_info', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\BlacklistController::getBlacklistInfo'], ['email'], ['GET' => 0], null, false, true, null]],
        666 => [[['_route' => 'api_campaign_copy', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::copyMessage'], ['messageId'], ['POST' => 0], null, false, false, null]],
        686 => [[['_route' => 'api_campaign_resume', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::resumeStuckCampaign'], ['messageId'], ['POST' => 0], null, false, false, null]],
        706 => [[['_route' => 'api_campaign_update_status', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::updateMessageStatus'], ['messageId'], ['PATCH' => 0], null, false, false, null]],
        724 => [[['_route' => 'api_campaign_send', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::sendMessage'], ['messageId'], ['POST' => 0], null, false, false, null]],
        744 => [[['_route' => 'api_campaign_resend', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::resendMessageToLists'], ['messageId'], ['POST' => 0], null, false, false, null]],
        768 => [[['_route' => 'api_campaign_test_send', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignActionController::testSendMessage'], ['messageId'], ['POST' => 0], null, false, false, null]],
        784 => [
            [['_route' => 'api_campaign_get_one', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::getMessage'], ['messageId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_campaign_update', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::updateMessage'], ['messageId'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_campaign_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignController::deleteMessage'], ['messageId'], ['DELETE' => 0], null, false, true, null],
        ],
        812 => [[['_route' => 'api_campaign_message_data_update', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\CampaignMessageDataController::updateMessageData'], ['messageId'], ['PATCH' => 0], null, false, false, null]],
        849 => [
            [['_route' => 'api_config_get_one', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::getOne'], ['key'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_config_update', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::update'], ['key'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_config_delete', '_controller' => 'PhpList\\RestBundle\\Configuration\\Controller\\ConfigController::delete'], ['key'], ['DELETE' => 0], null, false, true, null],
        ],
        886 => [[['_route' => 'api_editor_uploads_get_file', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EditorUploadController::getFile'], ['filename'], ['GET' => 0], null, false, true, null]],
        913 => [[['_route' => 'api_email_forward_forward', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\EmailForwardController::forwardMessage'], ['messageId'], ['POST' => 0], null, false, true, null]],
        965 => [[['_route' => 'api_list_message_get_lists_by_message', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::getListsByMessage'], ['messageId'], ['GET' => 0], null, false, false, null]],
        992 => [
            [['_route' => 'api_list_message_associate', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::associateMessageWithList'], ['messageId', 'listId'], ['POST' => 0], null, false, true, null],
            [['_route' => 'api_list_message_disassociate', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::disassociateMessageFromList'], ['messageId', 'listId'], ['DELETE' => 0], null, false, true, null],
        ],
        1012 => [[['_route' => 'api_list_message_remove_all_lists', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::removeAllListAssociationsForMessage'], ['messageId'], ['DELETE' => 0], null, false, false, null]],
        1043 => [[['_route' => 'api_list_message_check_association', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::checkAssociation'], ['messageId', 'listId'], ['GET' => 0], null, false, false, null]],
        1072 => [[['_route' => 'api_list_message_get_messages_by_list', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\ListMessageController::getMessagesByList'], ['listId'], ['GET' => 0], null, false, false, null]],
        1104 => [[['_route' => 'api_list_members_get_list', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\ListMembersController::getListMembers'], ['listId'], ['GET' => 0], null, false, false, null]],
        1136 => [[['_route' => 'api_list_members_get_count', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\ListMembersController::getSubscribersCount'], ['listId'], ['GET' => 0], null, false, false, null]],
        1153 => [
            [['_route' => 'api_subscriber_list_get_one', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::getList'], ['listId'], ['GET' => 0], null, false, true, null],
            [['_route' => 'api_subscriber_list_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::deleteList'], ['listId'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'api_subscriber_list_update', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriberListController::updateList'], ['listId'], ['PUT' => 0], null, false, true, null],
        ],
        1183 => [
            [['_route' => 'api_subscription_create', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriptionController::createSubscription'], ['listId'], ['POST' => 0], null, false, false, null],
            [['_route' => 'api_subscription_delete', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscriptionController::deleteSubscriptions'], ['listId'], ['DELETE' => 0], null, false, false, null],
        ],
        1225 => [[['_route' => 'api_template_create_default', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::createDefaultTemplate'], ['key'], ['POST' => 0], null, false, true, null]],
        1239 => [[['_route' => 'api_template_get_one', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::getTemplate'], ['templateId'], ['GET' => 0], null, false, true, null]],
        1256 => [[['_route' => 'api_template_update', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::updateTemplates'], ['templateId'], ['PUT' => 0], null, false, true, null]],
        1270 => [[['_route' => 'api_template_delete', '_controller' => 'PhpList\\RestBundle\\Messaging\\Controller\\TemplateController::delete'], ['templateId'], ['DELETE' => 0], null, false, true, null]],
        1312 => [[['_route' => 'api_subscribe_pages_get_public', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePagePublicController::getPublicPage'], ['pageId'], ['GET' => 0], null, false, true, null]],
        1332 => [
            [['_route' => 'api_subscribe_pages_subscribe', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePagePublicController::subscribe'], ['pageId'], ['POST' => 0], null, false, true, null],
            [['_route' => 'api_subscribe_pages_unsubscribe', '_controller' => 'PhpList\\RestBundle\\Subscription\\Controller\\SubscribePagePublicController::unsubscribe'], ['pageId'], ['DELETE' => 0], null, false, true, null],
        ],
        1368 => [[['_route' => 'campaign_edit', '_controller' => 'PhpList\\WebFrontend\\Controller\\CampaignsController::edit'], ['campaignId'], ['GET' => 0], null, false, false, null]],
        1404 => [[['_route' => 'list_list_subscribers', '_controller' => 'PhpList\\WebFrontend\\Controller\\ListsController::view'], ['listId'], ['GET' => 0], null, false, false, null]],
        1434 => [[['_route' => 'public_edit', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicPagesController::edit'], ['pageId'], ['GET' => 0], null, false, false, null]],
        1464 => [[['_route' => 'public_unsubscribe', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::unsubscribe'], ['pageId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1497 => [[['_route' => 'public_unsub_images', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::getImages'], ['fileName'], null, null, false, true, null]],
        1545 => [[['_route' => 'public_sub_images', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::getImages'], ['fileName'], null, null, false, true, null]],
        1578 => [[['_route' => 'public_sub_styles', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::getImages'], ['fileName'], null, null, false, true, null]],
        1592 => [[['_route' => 'public_subscribe', '_controller' => 'PhpList\\WebFrontend\\Controller\\PublicSubscribeController::subscribe'], ['pageId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1629 => [[['_route' => 'template_edit', '_controller' => 'PhpList\\WebFrontend\\Controller\\TemplatesController::edit'], ['templateId'], ['GET' => 0], null, false, false, null]],
        1668 => [
            [['_route' => 'translations', '_controller' => 'PhpList\\WebFrontend\\Controller\\TranslationsController::messages'], ['locale'], ['GET' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
