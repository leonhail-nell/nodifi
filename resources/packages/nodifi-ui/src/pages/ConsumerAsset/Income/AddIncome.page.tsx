import {
  ContentSection,
  IncomeFormMapper,
  IncomeSummaryTable,
  IncomeTypeSelector,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AddIncomeFormDefaults } from '@/constants/income';
import { useApplicant, useApplicants, useApplicationType, useCreateIncome, useIncomes } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditIncomeFormSchemaType, editIncomeFormSchema } from '@/schemas';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box } from '@mui/material';
import { t } from 'i18next';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AddIncome = () => {
  const { application, person } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { data: applicantIncomes } = useIncomes(application, person);
  const { mutate: createIncome, isLoading: createIncomeIsLoading } = useCreateIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });
  const [expanded, setExpanded] = useState(true);

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: AddIncomeFormDefaults(person),
    mode: 'onBlur',
  });
  const { setValue, watch, handleSubmit, getValues, reset } = methods;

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
                  navigate('../');
                }
              },
              onError: () => {
                addNotification({ title: 'Failed to add income', severity: 'error' });
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, application, createIncome, handleSubmit, navigate, person, reset]
  );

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
          <>
            <Box marginBottom={2}>
              <ContentSection heading="Income Summary" expanded={expanded} onExpanded={() => setExpanded(!expanded)}>
                <IncomeSummaryTable
                  incomes={[...(applicantIncomes?.currentIncomes ?? []), ...(applicantIncomes?.previousIncomes ?? [])]}
                />
              </ContentSection>
            </Box>

            <FormProvider {...methods}>
              <IncomeFormMapper kind={kind} applicants={applicants} />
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
            onClick: () => navigate('../'),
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
  );
};
