import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  CommercialEntityForm,
  commercialEntityFormSchema,
  CommercialEntitySchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeEditBusinessFormDefaults,
  UnsavedChangesDialog,
  useBusiness,
  useNavigation,
  useNode,
  useNotifications,
  useUpdateBusiness,
  useValidatedParams,
} from '@nodifi/ui';
import { useRef } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const NodeBusinessDetails = () => {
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
  const { addNotification } = useNotifications();
  const { data: node } = useNode(application, nodeId);
  const { mutate: updateBusiness, isPending } = useUpdateBusiness();
  const { data: business, isSuccess } = useBusiness(application, node?.entity.id);

  const methods = useForm<CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: RoleTreeEditBusinessFormDefaults,
    mode: 'onBlur',
    ...(isSuccess ? { values: business } : {}),
  });
  const {
    handleSubmit,
    formState: { isValid, isDirty },
  } = methods;

  const handleSave = () => {
    if (!isDirty) {
      return;
    }

    handleSubmit(
      (data) => {
        updateBusiness(
          {
            application,
            business: node?.entity.id,
            data,
          },
          {
            onSuccess: () =>
              navigate(
                paths.applications.application.business.entities.structure.node.details.href(
                  application,
                  structure,
                  nodeId
                )
              ),
            onError: () =>
              addNotification({
                description: 'Failed to update business node',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <UnsavedChangesDialog shouldBlock={() => !isValid && !ignoreValidationBlockRef.current} onNavigate={handleSave} />

      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <PageTitle title={'Edit Business Details'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <CommercialEntityForm enableSearch />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () =>
            navigate(
              paths.applications.application.business.entities.structure.node.income.business.href(
                application,
                structure,
                nodeId
              )
            ),
          buttonProps: {
            loading: isPending,
          },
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

export default NodeBusinessDetails;
