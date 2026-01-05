import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  ActionButtons,
  CommercialEntityForm,
  CommercialEntitySchemaType,
  DeleteDialog,
  EquifaxBusinessReportDrawer,
  EquifaxEnableIntegrationDrawer,
  EquifaxThemeProvider,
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
  useDeleteNode,
  useEquifaxIntegration,
  useModal,
  useNode,
  useNotifications,
  useUpdateBusiness,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const RoleTreeEditBusinessDetails = () => {
  const navigate = useNavigate();
  const { isCommercial, isIndividualForBusiness } = useApplicationType();
  const { application, structure, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { addNotification } = useNotifications();
  const { mutate: deleteNode, isPending: deleteNodeIsPending } = useDeleteNode();
  const { mutate: updateBusiness } = useUpdateBusiness({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved business details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save business details' }),
  });
  const { data: business, isSuccess, isFetching } = useBusiness(application, node?.entity.id);

  const { hasEquifaxAccess, handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(
    Modal.EquifaxBusinessReportDrawer
  );
  const [setOpen, setClose, isOpen] = useModal(Modal.GuarantorDeleteDialog);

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

  const [legalEntityName, businessName, abn, acn] = useWatch({
    control,
    name: ['legalEntityName', 'businessName', 'abn', 'acn'],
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

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <EquifaxThemeProvider>
          <PageTitle title={'Edit Business Details'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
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
