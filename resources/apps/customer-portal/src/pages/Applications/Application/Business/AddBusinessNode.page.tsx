import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusiness,
  commercialEntityFormSchema,
  CommercialEntitySchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeAddBusinessFormDefaults,
  useAddBusiness,
  useExistingBusinesses,
  useNavigation,
  useNotifications,
} from '@nodifi/ui';
import { addExistingBusiness, addNewBusiness } from '@nodifi/utils';
import { useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Location, useLocation, useNavigate, useParams } from 'react-router-dom';

const AddBusinessNode = () => {
  const navigate = useNavigate();
  const { application, structure, node } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(paths.applications.application.business.entities.structure.href(application || '', structure || '')),
    navigateLabel: 'Application',
  });

  const { mutate: addBusiness, isPending } = useAddBusiness();
  const location: Location<{ partKind: App.Data.KindData } | undefined> = useLocation();
  const { addNotification } = useNotifications();
  const existingBusinesses = useExistingBusinesses(application, node);

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: RoleTreeAddBusinessFormDefaults,
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const handleAdd = () => {
    if (!application || !node || !structure) {
      console.error('Missing required parameters: application, node, or structure');

      return;
    }

    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingBusiness({
            addBusiness,
            data,
            application,
            node,
            partKindId: location.state?.partKind.id,
            onSuccess: () =>
              navigate(paths.applications.application.business.entities.structure.href(application, structure)),
            onError: () =>
              addNotification({
                description: 'Failed to add business node',
                severity: 'error',
              }),
          });
        } else {
          addNewBusiness({
            addBusiness,
            data,
            application,
            node,
            partKindId: location.state?.partKind.id,
            onSuccess: () =>
              navigate(paths.applications.application.business.entities.structure.href(application, structure)),
            onError: () =>
              addNotification({
                description: 'Failed to add business node',
                severity: 'error',
              }),
          });
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const pageTitle = useMemo(
    () =>
      location.state?.partKind.id === NodifiEnumKindsPart.Partner ||
      location.state?.partKind.id === NodifiEnumKindsPart.Trustee
        ? `Add ${location.state?.partKind.name} (Business)`
        : `Add ${location.state?.partKind.name}`,
    [location.state?.partKind.name, location.state?.partKind.id]
  );

  if (!application || !node || !structure) {
    console.error('Missing required parameters: application, node, or structure');

    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <AddBusiness
            existingBusinessOptions={existingBusinesses.data}
            isTrust={location.state?.partKind.id === NodifiEnumKindsPart.Trustee}
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: isPending,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(paths.applications.application.business.entities.structure.href(application, structure)),
        }}
      />
    </PageContainer>
  );
};

export default AddBusinessNode;
