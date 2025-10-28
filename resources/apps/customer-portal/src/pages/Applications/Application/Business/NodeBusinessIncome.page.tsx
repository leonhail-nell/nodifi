import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  EditBusinessIncomeForm,
  editBusinessIncomeFormSchema,
  EditBusinessIncomeFormSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
  useBusiness,
  useCreateOrUpdateBusinessIncome,
  useEntityStructureBusinessIncome,
  useNavigation,
  useNode,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useRef } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const NodeBusinessIncome = () => {
  const ignoreValidationBlockRef = useRef(false);
  const navigate = useNavigate();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        paths.applications.application.business.entities.structure.node.details.href(
          application || '',
          structure || '',
          nodeId || ''
        )
      ),
    navigateLabel: 'Entity Overview',
  });
  const node = useNode(application, nodeId);
  const { addNotification } = useNotifications();
  const { data: business, isLoading } = useBusiness(application, node.data?.entity.id);
  const { data: businessIncome, isSuccess } = useEntityStructureBusinessIncome(application, node.data?.entity.id);
  const { mutate: createOrUpdateBusinessIncome } = useCreateOrUpdateBusinessIncome();

  const methods = useForm<EditBusinessIncomeFormSchemaType>({
    resolver: zodResolver(editBusinessIncomeFormSchema),
    defaultValues: {
      incomeVerificationMethod: null,
      reportingPeriod: null,
      revenue: '',
      depreciation: '',
      profitBeforeTaxAnnual: '',
    },
    mode: 'onBlur',
    ...(isSuccess && { values: businessIncome }),
  });

  const {
    handleSubmit,
    control,
    formState: { isDirty, isValid },
  } = methods;

  const handleSave = useCallback(() => {
    if (!isDirty) {
      return;
    }

    handleSubmit(
      (data) => {
        createOrUpdateBusinessIncome(
          {
            application,
            business: node.data?.entity.id,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                title: 'Business income updated',
                severity: 'success',
              });
              navigate(
                paths.applications.application.business.entities.structure.node.details.href(
                  application,
                  structure,
                  nodeId
                )
              );
            },
            onError: () => {
              addNotification({
                title: 'Failed to update business income',
                severity: 'error',
              });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [
    addNotification,
    application,
    createOrUpdateBusinessIncome,
    handleSubmit,
    isDirty,
    navigate,
    node.data?.entity.id,
    nodeId,
    structure,
  ]);

  if (!node.data?.entity.id) {
    console.error('Missing required parameters: Business ID');
    return null;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <UnsavedChangesDialog shouldBlock={() => !isValid && !ignoreValidationBlockRef.current} onNavigate={handleSave} />

      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <PageTitle title={'Business Income'} subtitle={business?.legalEntityName} />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <EditBusinessIncomeForm control={control} />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () =>
            navigate(
              paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
                application,
                structure,
                nodeId
              )
            ),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => {
            ignoreValidationBlockRef.current = true;
            navigate(
              paths.applications.application.business.entities.structure.node.details.href(
                application,
                structure,
                nodeId
              )
            );
          },
        }}
      />
    </PageContainer>
  );
};
export default NodeBusinessIncome;
