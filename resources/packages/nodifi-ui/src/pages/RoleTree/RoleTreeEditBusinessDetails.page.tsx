import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AbnLookupDrawer,
  CommercialEntityForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../components';
import { AbnLookupDrawerProps } from '../../components/AbnLookup/AbnLookupDrawer.component';
import { Modal } from '../../constants';
import { useBusiness, useModal, useNode, useUpdateBusiness } from '../../hooks';
import { useNotifications } from '../../providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '../../schemas';
import { ApplicationFormNavigationButtonProps } from '../../types';

type RoleTreeEditBusinessDetailsProps = {
  nextButtonProps: ApplicationFormNavigationButtonProps;
};

export const RoleTreeEditBusinessDetails = ({ nextButtonProps }: RoleTreeEditBusinessDetailsProps) => {
  const navigate = useNavigate();
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const { addNotification } = useNotifications();
  const { mutate: updateBusiness } = useUpdateBusiness({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved business details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save business details' }),
  });
  const business = useBusiness(application, node.data?.entity.id);
  const methods = useForm<CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: {
      selectExisting: false,
      id: '',
      entityType: undefined,
      trustType: null,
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
  const {
    handleSubmit,
    setValue,
    formState: { isValid, isDirty },
  } = methods;

  const [open, close] = useModal(Modal.SearchAbnDrawer);

  const handleSave = useCallback(() => {
    if (!isDirty) {
      return;
    }

    handleSubmit(
      (data) => {
        updateBusiness({
          application,
          business: node.data?.entity.id,
          data,
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [isDirty, handleSubmit, updateBusiness, application, node.data?.entity.id]);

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

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent>
        <PageLoader isLoading={!!business.isFetching} />

        <FormProvider {...methods}>
          <CommercialEntityForm onClickSearch={open} />
        </FormProvider>
      </PageContent>

      <AbnLookupDrawer onSelected={handleSelectAbn} />

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(nextButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
