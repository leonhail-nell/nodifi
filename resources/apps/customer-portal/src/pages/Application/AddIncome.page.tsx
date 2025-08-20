import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import {
  AddIncomeContent,
  AddIncomeFormDefaults,
  editIncomeFormSchema,
  EditIncomeFormSchemaType,
  IncomeTypeSelector,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCreateIncome,
  useIncomes,
  useNotifications,
} from '@nodifi/ui';
import { subDays } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const AddIncome = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { applicationId, personId } = useParams();
  const { data: applicantIncomes } = useIncomes(applicationId, personId, { useErrorBoundary: true });
  const { mutate: createIncome, isPending: createIncomeIsLoading } = useCreateIncome();

  const shouldDefaultToSecondary = useMemo(
    () =>
      applicantIncomes?.currentIncomes &&
      applicantIncomes?.currentIncomes.filter(
        (data: App.ApplicationForms.Incomes.Data.Responses.IncomeData) =>
          data.situation === NodifiEnumValuesIncomeSituation.Current
      ).length > 0,
    [applicantIncomes?.currentIncomes]
  );

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: AddIncomeFormDefaults(personId, shouldDefaultToSecondary),
    mode: 'onBlur',
  });
  const { control, handleSubmit, setValue } = methods;

  const [kind, situation] = useWatch({ control, name: ['kind', 'situation'] });
  const isPreviousIncome = useMemo(() => situation === NodifiEnumValuesIncomeSituation.Previous, [situation]);

  const earliestIncomeStartDate = useMemo(() => {
    if (!isPreviousIncome || !applicantIncomes?.currentIncomes || applicantIncomes.currentIncomes.length === 0) return;

    const earliestStartDate = [...applicantIncomes.currentIncomes, ...applicantIncomes.previousIncomes]?.reduce(
      (latest, current) => {
        const currentStartDate = new Date(current.startDate ?? '');
        return currentStartDate < latest ? currentStartDate : latest;
      },
      new Date()
    );

    return subDays(earliestStartDate, 1);
  }, [applicantIncomes?.currentIncomes, applicantIncomes?.previousIncomes, isPreviousIncome]);

  const handleSelect = useCallback(
    (kind: string) => {
      setValue('kind', kind);

      if (earliestIncomeStartDate) {
        setValue('individualIncome.endDate', earliestIncomeStartDate);
      }
    },
    [earliestIncomeStartDate, setValue]
  );

  const handleSave = useCallback(() => {
    if (!applicationId || !personId) return;

    handleSubmit(
      (data) => {
        createIncome(
          { application: applicationId, person: personId, data },
          {
            onSuccess: () => {
              addNotification({ title: 'Successfully income added', severity: 'success' });
              navigate(paths.applications.application.individual.income.person.href(applicationId, personId));
            },
            onError: () => {
              addNotification({ title: 'Failed to add income', severity: 'error' });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, applicationId, createIncome, handleSubmit, navigate, personId]);

  if (!applicationId || !personId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader>
        <NavigationBack to={paths.applications.application.individual.income.person.href(applicationId, personId)} />

        <PageTitle title={'Add Income'} subtitle={applicantIncomes?.name} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          {!kind ? (
            <IncomeTypeSelector onSelected={(item) => handleSelect(item.id)} />
          ) : (
            <AddIncomeContent
              control={control}
              applicantIncomes={applicantIncomes}
              shouldDefaultToSecondary={shouldDefaultToSecondary}
              onSelect={handleSelect}
            />
          )}
        </FormProvider>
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
            onClick: () =>
              navigate(paths.applications.application.individual.income.person.href(applicationId, personId)),
          }}
        />
      )}
    </PageContainer>
  );
};

export default AddIncome;
