import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsReference } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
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
} from '../../../components';
import { ReferenceFormDefaults } from '../../../constants';
import { useAddReference } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { ReferenceEditorSchemaType, referenceEditorFormSchema } from '../../../schemas';
import { NodifiEnumKindsReferenceType } from '../../../types';

export const ReferencesBrokerAdd = () => {
  const [referenceType, setReferenceType] = useState<NodifiEnumKindsReferenceType>();
  const { application } = useParams();
  const { mutate: addReference, isLoading: addReferenceIsLoading } = useAddReference();
  const { addNotification } = useNotifications();

  const navigate = useNavigate();

  const methods = useForm<ReferenceEditorSchemaType>({
    resolver: zodResolver(referenceEditorFormSchema),
    defaultValues: ReferenceFormDefaults,
    mode: 'onBlur',
  });
  const { handleSubmit, setValue, reset } = methods;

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

  const handleBack = useCallback(() => {
    if (referenceType) {
      setReferenceType(undefined);
      return reset(ReferenceFormDefaults);
    }

    navigate('../');
  }, [navigate, referenceType, reset]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) => {
          addReference(
            { application, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully reference added', severity: 'success' });

                if (resetForm) {
                  reset();
                  setReferenceType(undefined);
                } else {
                  navigate('../');
                }
              },
              onError: () =>
                addNotification({
                  title: 'Failed to add reference',
                  severity: 'error',
                }),
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, addReference, application, handleSubmit, navigate, reset, setReferenceType]
  );

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <NavigationBack label="References" onClick={handleBack} />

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
            onClick: () => handleSave({ resetForm: false }),
            buttonProps: {
              loading: addReferenceIsLoading,
            },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate(`../`),
          }}
          quaternaryAction={{
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: addReferenceIsLoading },
          }}
        />
      )}
    </PageContainer>
  );
};
export default ReferencesBrokerAdd;
