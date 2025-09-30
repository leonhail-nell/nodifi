import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { useCallback, useState } from 'react';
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
  PolicyEditForm,
  PolicyTypeSelector,
  TypeSelectorValue,
} from '../../../../../components';
import { PolicyFormDefaults } from '../../../../../constants';
import { useAddPolicy } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { PolicyEditFormSchemaType, policyEditFormSchema } from '../../../../../schemas';
import { getKindById } from '../../../../../utils';

export const AddPolicy = () => {
  const { application } = useParams();
  const { mutate: addPolicy, isLoading: isAddingPolicy } = useAddPolicy();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [type, setType] = useState<App.Data.KindData>();

  const methods = useForm<PolicyEditFormSchemaType>({
    resolver: zodResolver(policyEditFormSchema),
    defaultValues: PolicyFormDefaults,
    mode: 'onBlur',
  });

  const { setValue, handleSubmit, reset } = methods;

  const handleTypeSelected = useCallback(
    (item: AccordionSelectorItem<TypeSelectorValue>) => {
      setValue('type', item.value.kind);
      setType({
        id: item.value.kind,
        name: getKindById(NodifiEnumKindsPurchase, item.value.kind).name,
      });
    },
    [setValue, setType]
  );

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) => {
          addPolicy(
            { application, data },
            {
              onSuccess: () => {
                addNotification({
                  title: 'Successfully policy added',
                  severity: 'success',
                });

                if (resetForm) {
                  reset(PolicyFormDefaults);
                  setType(undefined);
                } else {
                  navigate('../../');
                }
              },
              onError: () =>
                addNotification({
                  title: 'Failed to add Policy',
                  severity: 'error',
                }),
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, addPolicy, application, navigate, handleSubmit, reset, setType]
  );

  return (
    <PageContainer disableGutters={false} size={type ? 'md' : 'sm'}>
      <PageHeader>
        <NavigationBack label="Purchases" to={'../../'} />

        <PageTitle title={'Add Policy'} subtitle={type?.id ? t(`kinds:${type.id}`) : ''}></PageTitle>
      </PageHeader>

      <PageContent marginY={2}>
        {!type ? (
          <PolicyTypeSelector onSelected={handleTypeSelected} />
        ) : (
          <FormProvider {...methods}>
            <PolicyEditForm />
          </FormProvider>
        )}
      </PageContent>

      {!!type && (
        <>
          <PageActions
            primaryAction={{
              text: 'Save',
              onClick: () => handleSave({ resetForm: false }),
              buttonProps: {
                loading: isAddingPolicy,
              },
            }}
            secondaryAction={{ text: 'Cancel', onClick: () => navigate('../../') }}
            quaternaryAction={{
              text: 'Save & New',
              onClick: () => handleSave({ resetForm: true }),
              buttonProps: {
                loading: isAddingPolicy,
              },
            }}
          />
        </>
      )}
    </PageContainer>
  );
};
export default AddPolicy;
