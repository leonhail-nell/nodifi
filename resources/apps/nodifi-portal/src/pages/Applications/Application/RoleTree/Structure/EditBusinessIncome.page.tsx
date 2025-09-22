import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import {
  EditBusinessIncomeForm,
  EditBusinessIncomeFormSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
  editBusinessIncomeFormSchema,
  useApplicationType,
  useBusiness,
  useCreateOrUpdateBusinessIncome,
  useEntityStructureBusinessIncome,
  useNode,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export type EditBusinessIncomeType = {
  incomeVerificationMethod: string | null;
  reportingPeriod: string | null;
  revenue: string;
  depreciation: string;
  profitBeforeTaxAnnual: string;
};

const EditBusinessIncome = () => {
  const { application, structure, node: nodeId } = useParams();
  const { isIndividualForBusiness } = useApplicationType();
  const node = useNode(application, nodeId);
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { data: business, isLoading } = useBusiness(application, node.data?.entity.id);
  const { data: businessIncome, isSuccess } = useEntityStructureBusinessIncome(application, node.data?.entity.id);
  const { mutate: createOrUpdateBusinessIncome } = useCreateOrUpdateBusinessIncome({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved business income' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save business income' }),
  });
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
    formState: { isValid, isDirty },
  } = methods;

  const { back, next } = useMemo(() => {
    if (isIndividualForBusiness) {
      return {
        next: paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        ),
        back: paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
          application,
          structure,
          nodeId
        ),
      };
    }

    return {
      next: paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.href(
        application,
        structure,
        nodeId
      ),
      back: paths.applications.application.business.entityStructure.roleTree.structure.node.details.href(
        application,
        structure,
        nodeId
      ),
    };
  }, [application, structure, nodeId, isIndividualForBusiness]);

  const handleSave = useCallback(() => {
    if (!application || !isDirty) {
      return;
    }

    handleSubmit(
      (data) => {
        createOrUpdateBusinessIncome({
          application,
          business: node.data?.entity.id,
          data,
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, createOrUpdateBusinessIncome, handleSubmit, isDirty, node.data?.entity.id]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Add Business Income" subtitle={business?.legalEntityName} />
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent isLoading={isLoading}>
        <FormProvider {...methods}>
          <EditBusinessIncomeForm control={control} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(next),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(back),
        }}
      />
    </PageContainer>
  );
};

export default EditBusinessIncome;
