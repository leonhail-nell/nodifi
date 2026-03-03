import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import OpenInNew from '@mui/icons-material/OpenInNew';
import { IconButton, Stack, Tooltip, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  ActionButtons,
  ApplicationBusinessLinkDrawerContainer,
  CommercialEntityForm,
  CommercialEntitySchemaType,
  DeleteDialog,
  EquifaxBusinessReportDrawer,
  EquifaxEnableIntegrationDrawer,
  EquifaxThemeProvider,
  LinkStatusChip,
  LinkedContactPreviewDrawer,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  RoleTreeEditBusinessFormDefaults,
  UnsavedChangesDialog,
  commercialEntityFormSchema,
  useApplicationType,
  useBusiness,
  useCurrentUser,
  useDeleteNode,
  useEquifaxIntegration,
  useModal,
  useNode,
  useNotifications,
  useUpdateBusiness,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router';

const RoleTreeEditBusinessDetails = () => {
  const navigate = useNavigate();
  const { isNewCrm } = useCurrentUser();
  const { isCommercial, isIndividualForBusiness } = useApplicationType();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
  const { data: node } = useNode(application, nodeId);
  const { addNotification } = useNotifications();
  const { mutate: deleteNode, isPending: deleteNodeIsPending } = useDeleteNode();
  const { mutate: updateBusiness, isPending: updateBusinessIsPending } = useUpdateBusiness({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved business details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save business details' }),
  });
  const { data: business, isSuccess, isFetching } = useBusiness(application, node?.entity.id);

  const { hasEquifaxAccess, handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(
    Modal.EquifaxBusinessReportDrawer
  );
  const [setOpen, setClose, isOpen] = useModal(Modal.GuarantorDeleteDialog);
  const [openLinkDrawer, closeLinkDrawer, isLinkDrawerOpen] = useModal(Modal.ApplicationBusinessLinkDrawer);
  const [openPreviewDrawer, closePreviewDrawer, isPreviewDrawerOpen] = useModal(
    Modal.ApplicationBusinessLinkedPreviewDrawer
  );

  const methods = useForm<CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: RoleTreeEditBusinessFormDefaults,
    mode: 'onBlur',
    ...(isSuccess ? { values: business } : {}),
  });
  const {
    handleSubmit,
    formState: { isValid, isDirty },
    control,
  } = methods;

  const { to } = useMemo(() => {
    if (isCommercial) {
      return {
        to: paths.applications.application.commercial.discovery.roleTree.structure.node.financialData.href(
          application,
          structure,
          nodeId
        ),
      };
    }

    if (isIndividualForBusiness) {
      return {
        to: paths.applications.application.individual.guarantor.roleTree.structure.node.income.href(
          application,
          structure,
          nodeId
        ),
      };
    }

    return {
      to: paths.applications.application.business.entityStructure.roleTree.structure.node.income.href(
        application,
        structure,
        nodeId
      ),
    };
  }, [isCommercial, application, structure, nodeId, isIndividualForBusiness]);

  const isGuarantor = useMemo(() => node?.kind.id === NodifiEnumKindsPart.Guarantor, [node]);

  const [legalEntityName, businessName, abn, acn, entityType, trustType] = useWatch({
    control,
    name: ['legalEntityName', 'businessName', 'abn', 'acn', 'entityType', 'trustType'],
  });

  const handleSave = useCallback(() => {
    if (!isDirty || !application) {
      return;
    }

    handleSubmit(
      (data) => {
        updateBusiness({
          application,
          business: node?.entity.id,
          data,
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [isDirty, handleSubmit, updateBusiness, application, node?.entity.id]);

  const pageActions = useMemo(() => {
    const actions: ActionButtons[] = [];

    if (showEquifaxButton) {
      actions.push({
        label: 'Equifax Reports',
        onClick: handleOpenEquifaxDrawer,
      });
    }

    return actions;
  }, [handleOpenEquifaxDrawer, showEquifaxButton]);

  const handleDelete = useCallback(() => {
    deleteNode(
      { application, node: node?.id },
      {
        onSuccess: () => {
          setClose();
          navigate(`../../../../`);
        },
        onError: () => addNotification({ title: 'Error deleting guarantor', severity: 'error' }),
      }
    );
  }, [deleteNode, addNotification, application, node, setClose, navigate]);

  const isLinkedToContact = !!business?.linkedOrganisation?.id;

  const handleLinkStatusClick = useCallback(() => {
    if (isLinkedToContact) {
      openPreviewDrawer();
    } else {
      openLinkDrawer();
    }
  }, [isLinkedToContact, openPreviewDrawer, openLinkDrawer]);

  const handleUnlink = useCallback(() => {
    if (!node?.entity.id) return;

    updateBusiness(
      {
        application,
        business: node.entity.id,
        data: { organisationId: null },
      },
      {
        onSuccess: () => {
          addNotification({ title: 'Contact unlinked successfully', severity: 'success' });
          closePreviewDrawer();
        },
        onError: () => addNotification({ title: 'Failed to unlink contact', severity: 'error' }),
      }
    );
  }, [addNotification, application, closePreviewDrawer, node?.entity.id, updateBusiness]);

  const defaultSearchValues = useMemo(
    () => ({
      entityName: legalEntityName ?? '',
      abn: abn ?? '',
      acn: acn ?? '',
      entityType: entityType ?? undefined,
      trustType: trustType ?? undefined,
    }),
    [legalEntityName, abn, acn, entityType, trustType]
  );

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <EquifaxThemeProvider>
          <PageTitle
            title={'Edit Business Details'}
            endAdornment={
              <Stack direction="row" spacing={1} alignItems="center">
                {isNewCrm && (
                  <>
                    <LinkStatusChip
                      isLinked={isLinkedToContact}
                      linkedContactName={business?.linkedOrganisation?.displayName}
                      onClick={handleLinkStatusClick}
                    />

                    {business?.linkedOrganisation?.id && (
                      <Tooltip title="View Contact" placement={'top'}>
                        <IconButton
                          href={`/organisations/${business?.linkedOrganisation?.id}`}
                          component={'a'}
                          target={'_blank'}
                          rel={'noopener noreferrer'}
                        >
                          <OpenInNew />
                        </IconButton>
                      </Tooltip>
                    )}
                  </>
                )}
                <PageTitleActionButtons actions={pageActions} />
              </Stack>
            }
          />
        </EquifaxThemeProvider>
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent>
        <PageLoader isLoading={!!isFetching} />

        <FormProvider {...methods}>
          <CommercialEntityForm enableSearch />
        </FormProvider>
      </PageContent>

      {hasEquifaxAccess && (
        <EquifaxBusinessReportDrawer
          application={application}
          availableProducts={business?.availableReports ?? []}
          businessData={{ id: node?.entity.id, legalEntityName, businessName, abn, acn }}
        />
      )}
      <EquifaxEnableIntegrationDrawer />

      {isNewCrm && (
        <>
          <ApplicationBusinessLinkDrawerContainer
            open={!!isNewCrm && isLinkDrawerOpen}
            onClose={closeLinkDrawer}
            application={application!}
            businessId={business?.id ?? ''}
            defaultSearchValues={defaultSearchValues}
            canAccessNewCRM={isNewCrm}
          />
          <LinkedContactPreviewDrawer
            id={business?.linkedOrganisation?.id}
            type={'organisation'}
            open={!!isNewCrm && isPreviewDrawerOpen}
            onClose={closePreviewDrawer}
            onUnlink={handleUnlink}
            isUnlinking={updateBusinessIsPending}
            entityName={business?.linkedOrganisation?.displayName ?? ''}
            entityType={business?.linkedOrganisation?.entityType?.name ?? ''}
            abn={business?.linkedOrganisation?.abn ?? ''}
            acn={business?.linkedOrganisation?.acn ?? ''}
          />
        </>
      )}

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(to),
        }}
        tertiaryAction={
          isGuarantor
            ? {
                text: 'Delete',
                onClick: setOpen,
                buttonProps: {
                  variant: 'text',
                  color: 'error',
                  startIcon: <DeleteOutlined />,
                },
              }
            : undefined
        }
      />
      <DeleteDialog
        title={'Delete Guarantor'}
        onCancel={setClose}
        onClose={setClose}
        onDelete={handleDelete}
        isLoading={deleteNodeIsPending}
        open={isOpen}
      >
        <Stack spacing={2}>
          <Typography>Are you sure you want to delete this guarantor from the application?</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};

export default RoleTreeEditBusinessDetails;
