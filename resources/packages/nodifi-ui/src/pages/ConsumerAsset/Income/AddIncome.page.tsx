import {
  IncomeFormMapper,
  IncomeTypeSelector,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AddIncomeFormDefaults } from '@/constants/income';
import { useApplicant, useApplicants, useCreateIncome } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditIncomeFormSchemaType, editIncomeFormSchema } from '@/schemas';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AddIncome = () => {
  const { application, person } = useParams();
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { mutate: createIncome, isLoading: createIncomeIsLoading } = useCreateIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: AddIncomeFormDefaults(person),
    mode: 'onBlur',
  });
  const { setValue, watch, handleSubmit, reset, getValues } = methods;

  const handleSelect = useCallback(
    (selectedItem: { value: { kind: string } }) => {
      setValue('kind', selectedItem.value.kind);
    },
    [setValue]
  );

  const kind = watch('kind');

  const title = useMemo(() => {
    return kind ? `Add ${t(`kinds:${kind}`)} Income` : `Add Income`;
  }, [kind]);

  const handleBack = useCallback(() => {
    if (getValues('kind')) {
      return reset(AddIncomeFormDefaults(person));
    }

    navigate('../');
  }, [getValues, navigate, person, reset]);

  const handleSave = useCallback(() => {
    if (!application || !person) return;

    handleSubmit(
      (data) => {
        createIncome(
          { application, person, data },
          {
            onSuccess: () => {
              navigate('../');
            },
            onError: () => {
              addNotification({ title: 'Failed to add income', severity: 'error' });
            },
          }
        );
      },
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addNotification, application, createIncome, handleSubmit, navigate, person]);

  useEffect(() => {
    setValue(
      'situation',
      data?.currentIncomes && data?.currentIncomes.length <= 0
        ? NodifiEnumValuesIncomeSituation.Current
        : NodifiEnumValuesIncomeSituation.Secondary
    );
  }, [data?.currentIncomes, setValue]);

  return (
    <PageContainer size={kind ? 'lg' : 'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack onClick={handleBack} />

        <PageTitle title={title} subtitle={data?.name} subtitleProps={{ textTransform: 'capitalize' }}></PageTitle>
      </PageHeader>

      <PageContent>
        {!kind ? (
          <IncomeTypeSelector onSelected={handleSelect} />
        ) : (
          <FormProvider {...methods}>
            <IncomeFormMapper kind={kind} applicants={applicants} />
          </FormProvider>
        )}
      </PageContent>

      {!!kind && (
        <PageActions
          primaryAction={{
            text: 'Save',
            onClick: handleSave,
            buttonProps: { loading: createIncomeIsLoading },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate('../'),
          }}
        />
      )}
    </PageContainer>
  );
};
