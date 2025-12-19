import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusiness as AddBusinessBlock,
  CommercialEntitySchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeAddBusinessFormDefaults,
  commercialEntityFormSchema,
  useAddBusiness,
  useApplicationType,
  useExistingBusinesses,
  useNotifications,
} from '@nodifi/ui';
import { addExistingBusiness, addNewBusiness } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router';

const RoleTreeAddBusiness = () => {
  const { application, node } = useParams();
  const { isCommercial, isIndividualForBusiness } = useApplicationType();
  const navigate = useNavigate();
  const location: Location<{ partKind: App.Data.KindData } | undefined> = useLocation();
  const { mutate: addBusiness, isPending } = useAddBusiness();
  const notifications = useNotifications();
  const existingBusinesses = useExistingBusinesses({ application, partId: node });

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: RoleTreeAddBusinessFormDefaults,
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onChange',
  });
  const { handleSubmit } = methods;

  const { to, label } = useMemo(() => {
    if (isIndividualForBusiness) {
      return { to: paths.applications.application.individual.guarantor.href(application), label: 'Entity Structure' };
    }

    if (isCommercial) {
      return { to: paths.applications.application.commercial.discovery.href(application), label: 'Discovery' };
    }

    return { to: paths.applications.application.business.entityStructure.href(application), label: 'Entity Structure' };
  }, [isCommercial, application, isIndividualForBusiness]);

  const handleSuccess = useCallback(() => {
    navigate(to);
  }, [to, navigate]);

  const handleError = useCallback(() => {
    notifications.addNotification({
      description: 'Failed to add business node',
      severity: 'error',
    });
  }, [notifications]);

  const handleAdd = () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingBusiness({
            addBusiness,
            data,
            application,
            node,
            partKindId: location.state?.partKind.id,
            onSuccess: () => handleSuccess(),
            onError: () => handleError(),
          });
        } else {
          addNewBusiness({
            addBusiness,
            data,
            application,
            node,
            partKindId: location.state?.partKind.id,
            onSuccess: () => handleSuccess(),
            onError: () => handleError(),
          });
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const pageTitle =
    location.state?.partKind.id === NodifiEnumKindsPart.Partner ||
    location.state?.partKind.id === NodifiEnumKindsPart.Trustee
      ? `Add ${location.state?.partKind.name} (Business)`
      : `Add ${location.state?.partKind.name}`;

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <Link to={to}>
          <NavigationBack label={label} />
        </Link>

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent paddingX={2}>
        <FormProvider {...methods}>
          <AddBusinessBlock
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
          onClick: () => navigate(to),
        }}
      />
    </PageContainer>
  );
};

export default RoleTreeAddBusiness;
