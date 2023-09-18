<?php

declare(strict_types=1);

namespace App\Box\Enums;

enum BoxScope: string
{
    case RootReadOnly = 'root_readonly';

    case RootReadWrite = 'root_readwrite';

    case ManageManagedUsers = 'manage_managed_users';

    case ManageAppusers = 'manage_app_users';

    case ManageGroups = 'manage_groups';

    case ManageWebhook = 'manage_webhook';

    case ManageEnterpriseProperties = 'manage_enterprise_properties';

    case ManageDataRetention = 'manage_data_retention';

    case SignRequestsReadWrite = 'sign_requests.readwrite';

    case AnnotationEdit = 'annotation_edit';

    case AnnotationViewAll = 'annotation_view_all';

    case AnnotationViewSelf = 'annotation_view_self';

    case BaseExplorer = 'base_explorer';

    case BasePicker = 'base_picker';

    case BasePreview = 'base_preview';

    case BaseSiderbar = 'base_sidebar';

    case BaseUpload = 'base_upload';

    case ItemDelete = 'item_delete';

    case ItemDownload = 'item_download';

    case ItemPreview = 'item_preview';

    case ItemRename = 'item_rename';

    case ItemShare = 'item_share';

    case ItemUpload = 'item_upload';
}
