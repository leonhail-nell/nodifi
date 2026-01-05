import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsReference } from '@nodifi/types';
import {
  AccordionSelectorItem,
  NavigationBack,
  NodifiEnumKindsReferenceType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
  ReferenceEditorSchemaType,
  ReferenceFormDefaults,
  ReferencesTypeSelector,
  referenceEditorFormSchema,
  useAddReference,
  useApplicationType,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const ReferencesBrokerAdd = () => {
  const [referenceType, setReferenceType] = useState<NodifiEnumKindsReferenceType>();
  const { application } = useParams();
  const { isBusiness } = useApplicationType();
  const { mutate: addReference, isPending: addReferenceIsLoading } = useAddReference();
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

  const { back } = useMemo(() => {
    if (isBusiness) {
      return { back: paths.applications.application.business.references.href(application) };
    }

    return { back: paths.applications.application.individual.references.href(application) };
  }, [isBusiness, application]);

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

    navigate(back);
  }, [navigate, referenceType, reset, back]);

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
                  navigate(back);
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
    [addNotification, addReference, application, handleSubmit, navigate, reset, setReferenceType, back]
  );

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack label="References" onClick={handleBack} />} title={pageTitle} />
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
            onClick: () => navigate(back),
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
