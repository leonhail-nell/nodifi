import { NavigationBack } from '@/components/common/NavigationBack.component';
import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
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
  useBusiness,
  useNavigation,
  useNode,
  useNotifications,
  useUpdateBusiness,
} from '@nodifi/ui';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const NodeBusinessDetails = () => {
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
  const { handleSubmit } = methods;

  const handleSave = () => {
    if (!application || !nodeId || !structure) {
      console.error('Missing required parameters: application, node, or structure');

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

  if (!application || !nodeId || !structure) {
    console.error('Missing required parameters: application, node, or structure');

    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'}>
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
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: isPending,
          },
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

export default NodeBusinessDetails;
