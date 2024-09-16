import {
  AbnLookupDrawer,
  AbnLookupDrawerProps,
  CommercialEntityForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { Modal } from '@/constants';
import { useBusiness, useModal, useNode, useUpdateBusiness } from '@/hooks';
import { useNotifications } from '@/providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const RoleTreeEditBusinessDetails = () => {
  const navigate = useNavigate();
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const notifications = useNotifications();
  const updateBusiness = useUpdateBusiness();
  const business = useBusiness(application, node.data?.entity.id);
  const methods = useForm<CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: {
      selectExisting: false,
      id: '',
      entityType: undefined,
      abn: '',
      acn: '',
      legalEntityName: '',
      businessName: '',
      industry: null,
      address: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: undefined,
      },
      website: '',
      abnRegistrationDate: null,
      gstRegistrationDate: null,
      businessNotes: '',
    },
    mode: 'onBlur',
    ...(business.isSuccess ? { values: business.data } : {}),
  });
  const { handleSubmit, setValue } = methods;

  const [open, close] = useModal(Modal.SearchAbnDrawer);

  const handleSave = useCallback(() => {
    handleSubmit((data) => {
      updateBusiness.mutate(
        {
          application,
          business: node.data?.entity.id,
          data,
        },
        {
          onSuccess: () => navigate('../..'),
          onError: () => {
            notifications.addNotification({
              title: 'Business failed to update',
              severity: 'error',
            });
          },
        }
      );
    })();
  }, [application, updateBusiness, handleSubmit, navigate, node, notifications]);

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('abn', selected.abn ?? '');
      setValue('abnRegistrationDate', selected.abnRegistered ? new Date(selected.abnRegistered) : null);
      setValue('gstRegistrationDate', selected.gstRegistered ? new Date(selected.gstRegistered) : null);
      setValue('legalEntityName', selected.legalEntityName ?? '');
      setValue('acn', selected?.acn ?? '');
      close();
    },
    [close, setValue]
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Edit Business Details" />
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={!!business.isFetching} />

        <FormProvider {...methods}>
          <CommercialEntityForm onClickSearch={open} />
        </FormProvider>
      </PageContent>

      <AbnLookupDrawer onSelected={handleSelectAbn} />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
