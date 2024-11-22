import {
  AccordionSelectorItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
  ReferencesTypeSelector,
} from '@/components';
import { useAddReference } from '@/hooks';
import { useNotifications } from '@/providers';
import { ReferenceEditorSchemaType, referenceEditorFormSchema } from '@/schemas';
import { NodifiEnumKindsReferenceType } from '@/types';
import { NodifiEnumKindsReference } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferencesBrokerAdd = () => {
  const [referenceType, setReferenceType] = useState<NodifiEnumKindsReferenceType>();
  const { application } = useParams();
  const { mutate: addReference, isLoading: addReferenceIsLoading } = useAddReference();
  const { addNotification } = useNotifications();

  const navigate = useNavigate();

  const methods = useForm<ReferenceEditorSchemaType>({
    resolver: zodResolver(referenceEditorFormSchema),
    defaultValues: {
      relationship: null,
      businessName: '',
      name: '',
      phone: '',
      email: '',
      address: {
        placeId: '',
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: '',
      },
    },
    mode: 'onBlur',
  });
  const { handleSubmit, setValue } = methods;

  const pageTitle = useMemo(
    () => (referenceType ? `Add ${t(referenceType, { ns: 'kinds' })} Reference` : 'Add Reference'),
    [referenceType]
  );

  const handleSelectReferenceType = useCallback(
    (item: AccordionSelectorItem<NodifiEnumKindsReferenceType>) => {
      setValue('kindId', item.value);
      setReferenceType(item.value);

      if (item.value === NodifiEnumKindsReference.Accountant) {
        setValue('relationship', 'Accountant');
      }
    },
    [setValue]
  );

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        addReference(
          { application, data },
          {
            onSuccess: () => navigate('../'),
            onError: () =>
              addNotification({
                title: 'Failed to add reference',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.log('Errors: ', errors)
    )();
  }, [addNotification, addReference, application, handleSubmit, navigate]);

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <NavigationBack label="References" to={'../'} />

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent>
        {!referenceType ? (
          <ReferencesTypeSelector onSelected={handleSelectReferenceType} />
        ) : (
          <FormProvider {...methods}>
            <ReferenceEditor referenceBaseType={referenceType} />
          </FormProvider>
        )}
      </PageContent>

      {referenceType && (
        <PageActions
          primaryAction={{
            text: 'Save',
            onClick: handleSave,
            buttonProps: {
              loading: addReferenceIsLoading,
            },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate(`../`),
          }}
        />
      )}
    </PageContainer>
  );
};
