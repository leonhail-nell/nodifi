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
  useApplicationType,
  useBusiness,
  useNode,
  useNotifications,
  useUpdateBusiness,
  useValidatedParams,
} from '@nodifi/ui';
import { useRef } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const NodeBusinessDetails = () => {
  const ignoreValidationBlockRef = useRef(false);
  const { isIndividualForBusiness } = useApplicationType();
  const navigate = useNavigate();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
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
            onSuccess: isIndividualForBusiness
              ? () =>
                  navigate(
                    paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
                      application,
                      structure,
                      nodeId
                    )
                  )
              : () =>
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
        <PageTitle
          startAdornment={
            <NavigationBack
              label={isIndividualForBusiness ? 'Guarantor Overview' : 'Entity Overview'}
              to={
                isIndividualForBusiness
                  ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
                      application,
                      structure,
                      nodeId
                    )
                  : paths.applications.application.business.entities.structure.node.details.href(
                      application,
                      structure,
                      nodeId
                    )
              }
            />
          }
          title={'Edit Business Details'}
        />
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
              isIndividualForBusiness
                ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.business.href(
                    application,
                    structure,
                    nodeId
                  )
                : paths.applications.application.business.entities.structure.node.income.business.href(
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
              isIndividualForBusiness
                ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.business.href(
                    application,
                    structure,
                    nodeId
                  )
                : paths.applications.application.business.entities.structure.node.income.business.href(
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
