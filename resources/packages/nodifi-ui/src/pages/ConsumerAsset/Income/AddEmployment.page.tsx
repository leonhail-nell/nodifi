import {
  ContentSection,
  EmploymentHistoryFormMapper,
  IncomeSummaryTable,
  IncomeTypeSelector,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AddEmploymentFormDefaults } from '@/constants';
import { useApplicant, useApplicationType, useCreateIncome, useIncomes } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditIncomeFormSchemaType, editIncomeFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box } from '@mui/material';
import { subDays } from 'date-fns';
import { t } from 'i18next';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AddEmployment = () => {
  const { application, person } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { data: incomeData } = useIncomes(application, person, { useErrorBoundary: true });
  const { mutate: createIncome, isLoading: createIncomeIsLoading } = useCreateIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [expanded, setExpanded] = useState(true);

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: AddEmploymentFormDefaults,
    mode: 'onBlur',
  });
  const { setValue, watch, handleSubmit, getValues, reset } = methods;

  const earliestIncomeStartDate = useMemo(() => {
    if (!incomeData?.currentIncomes || incomeData.currentIncomes.length === 0) return;

    const earliestStartDate = [...incomeData.currentIncomes, ...incomeData.previousIncomes]?.reduce(
      (latest, current) => {
        const currentStartDate = new Date(current.startDate ?? '');
        return currentStartDate < latest ? currentStartDate : latest;
      },
      new Date()
    );

    return subDays(earliestStartDate, 1);
  }, [incomeData]);

  const handleBack = useCallback(() => {
    if (getValues('kind')) {
      return reset(AddEmploymentFormDefaults);
    }

    navigate('../../');
  }, [getValues, navigate, reset]);

  const handleSelect = useCallback(
    (selectedItem: { value: { kind: string } }) => {
      setValue('kind', selectedItem.value.kind);

      if (earliestIncomeStartDate) {
        setValue('individualIncome.endDate', earliestIncomeStartDate);
      }
    },
    [setValue, earliestIncomeStartDate]
  );

  const kind = watch('kind');

  const title = useMemo(() => {
    return kind ? `Add ${t(`kinds:${kind}`)} History` : 'Add Employment History';
  }, [kind]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !person) return;

      handleSubmit(
        (data) => {
          createIncome(
            { application, person, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully income added', severity: 'success' });

                if (resetForm) {
                  reset();
                } else {
                  navigate('../..');
                }
              },
              onError: () => {
                addNotification({ title: 'Failed to add employment', severity: 'error' });
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, application, createIncome, handleSubmit, navigate, person, reset]
  );

  return (
    <>
      <PageContainer size={kind ? 'lg' : 'sm'} disableGutters={false}>
        <PageHeader>
          <NavigationBack onClick={handleBack} />

          <PageTitle title={title} subtitle={data?.name} subtitleProps={{ textTransform: 'capitalize' }}></PageTitle>
        </PageHeader>

        <PageContent>
          {!kind ? (
            <IncomeTypeSelector onSelected={handleSelect} />
          ) : (
            <>
              <Box marginBottom={2}>
                <ContentSection heading="Income Summary" expanded={expanded} onExpanded={() => setExpanded(!expanded)}>
                  <IncomeSummaryTable
                    incomes={[...(incomeData?.currentIncomes ?? []), ...(incomeData?.previousIncomes ?? [])]}
                  />
                </ContentSection>
              </Box>

              <FormProvider {...methods}>
                <EmploymentHistoryFormMapper kind={kind} />
              </FormProvider>
            </>
          )}
        </PageContent>

        {!!kind && (
          <PageActions
            primaryAction={{
              text: 'Save',
              onClick: () => handleSave({ resetForm: false }),
              buttonProps: { loading: createIncomeIsLoading },
            }}
            secondaryAction={{
              text: 'Cancel',
              onClick: () => navigate('../..'),
            }}
            {...(!isCommercialLending && {
              quaternaryAction: {
                text: 'Save & New',
                onClick: () => handleSave({ resetForm: true }),
                buttonProps: { loading: createIncomeIsLoading },
              },
            })}
          />
        )}
      </PageContainer>
    </>
  );
};
