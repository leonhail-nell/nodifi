import { zodResolver } from '@hookform/resolvers/zod';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  IndividualBusinessDetailsContent,
  individualBusinessDetailsSchema,
  IndividualBusinessDetailsSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
  useBusinessDetails,
  useNode,
  useNotifications,
  useUpdateBusinessDetails,
  useValidatedParams,
} from '@nodifi/ui';
import { useIsMutating } from '@tanstack/react-query';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const RoleTreeEditPersonBusinessDetails = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
  const { data: node } = useNode(application, nodeId);
  const isUpdatingUser = useIsMutating({
    mutationKey: ['useUpdatePerson'],
  });
  const {
    data: businessDetails,
    isSuccess,
    isFetching,
  } = useBusinessDetails(application, node?.entity.id, {
    useErrorBoundary: true,
    enabled: isUpdatingUser === 0,
  });
  const { mutate: updateBusinessDetails } = useUpdateBusinessDetails({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved business details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save business details' }),
  });

  const methods = useForm<IndividualBusinessDetailsSchemaType>({
    defaultValues: {
      abn: '',
      abnRegistrationDate: null,
      isGstRegistered: false,
      gstRegistrationDate: null,
      anzsicCode: null,
      address: null,
    },
    ...(isSuccess ? { values: businessDetails } : {}),
    mode: 'onBlur',
    resolver: zodResolver(individualBusinessDetailsSchema),
  });

  const {
    control,
    handleSubmit,
    setValue,
    trigger,
    formState: { isValid, isDirty },
  } = methods;

  const handleUpdate = () => {
    if (!isDirty) {
      return;
    }

    if (!node?.entity.id) {
      return addNotification({
        title: 'Person ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) => {
        updateBusinessDetails({
          application,
          person: node.entity.id,
          data,
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader mb={3}>
        <PageTitle title={'Business Details'} />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        <UnsavedChangesDialog shouldBlock={!isValid} onBlocked={trigger} onNavigate={handleUpdate} />

        <FormProvider {...methods}>
          <IndividualBusinessDetailsContent control={control} setValue={setValue} enableSearch />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () =>
            navigate(
              node?.meta.isRootNode
                ? paths.applications.application.commercial.discovery.roleTree.structure.node.financialData.href(
                    application,
                    structure,
                    nodeId
                  )
                : paths.applications.application.commercial.discovery.roleTree.structure.node.income.href(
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

export default RoleTreeEditPersonBusinessDetails;
