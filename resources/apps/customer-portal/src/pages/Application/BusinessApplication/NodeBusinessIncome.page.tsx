import { NavigationBack } from '@/components/common/NavigationBack.component';
import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import {
  EditBusinessIncomeForm,
  editBusinessIncomeFormSchema,
  EditBusinessIncomeFormSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBusiness,
  useCreateOrUpdateBusinessIncome,
  useEntityStructureBusinessIncome,
  useNavigation,
  useNode,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const NodeBusinessIncome = () => {
  const navigate = useNavigate();
  const { application, structure, node: nodeId } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        paths.applications.application.business.entities.structure.node.details.href(
          application || '',
          structure || '',
          nodeId || ''
        )
      ),
    navigateLabel: 'Business Overview',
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
    formState: { isDirty },
  } = methods;

  const handleSave = useCallback(() => {
    if (!application || !structure || !nodeId || !isDirty) {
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

  if (!application || !structure || !nodeId || !node.data?.entity.id) {
    console.error('Missing required parameters: application, structure, node, or business ID');

    return null;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <PageTitle title={'Business Income'} subtitle={business?.legalEntityName} />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <EditBusinessIncomeForm control={control} />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(
              paths.applications.application.business.entities.structure.node.details.href(
                application,
                structure,
                nodeId
              )
            ),
        }}
      />
    </PageContainer>
  );
};
export default NodeBusinessIncome;
