import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Box } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { subDays } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useMatch, useNavigate, useParams } from 'react-router-dom';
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
} from '../../../components';
import { AddEmploymentFormDefaults, AddIncomeFormDefaults } from '../../../constants';
import { useApplicant, useApplicants, useApplicationType, useCreateIncome, useIncomes } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditIncomeFormSchemaType, editIncomeFormSchema } from '../../../schemas';

export const AddIncome = () => {
  const isIndividualIncomeHistory = useMatch('/v2/applications/:application/individual/income/:income/employment/*');
  const isBusinessIncomeHistory = useMatch(
    '/v2/applications/:application/business/entity-structure/role-tree/:structure/:node/income/:income/employment/*'
  );
  const isCommercialIncomeHistory = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/income/:income/employment/*'
  );

  const isEmploymentHistory = useMemo(
    () => isIndividualIncomeHistory || isBusinessIncomeHistory || isCommercialIncomeHistory,
    [isIndividualIncomeHistory, isBusinessIncomeHistory, isCommercialIncomeHistory]
  );

  const { application, person } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { data: applicantIncomes } = useIncomes(application, person, { useErrorBoundary: true });
  const { mutate: createIncome, isLoading: createIncomeIsLoading } = useCreateIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [expanded, setExpanded] = useState(true);
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });

  const shouldDefaultToSecondary = useMemo(
    () =>
      data?.currentIncomes &&
      data?.currentIncomes.filter(
        (data: App.ApplicationForms.Incomes.Data.Responses.IncomeData) =>
          data.situation === NodifiEnumValuesIncomeSituation.Current
      ).length > 0,
    [data?.currentIncomes]
  );

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: isEmploymentHistory
      ? AddEmploymentFormDefaults
      : AddIncomeFormDefaults(person, shouldDefaultToSecondary),
    mode: 'onBlur',
  });
  const { control, setValue, handleSubmit, getValues, reset } = methods;

  const kind = useWatch({ control, name: 'kind' });
  const situation = useWatch({ control, name: 'situation' });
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
    (selectedItem: { value: { kind: string } }) => {
      setValue('kind', selectedItem.value.kind);

      if (earliestIncomeStartDate) {
        setValue('individualIncome.endDate', earliestIncomeStartDate);
      }
    },
    [earliestIncomeStartDate, setValue]
  );

  const navigationRoute = useCallback(
    (route: string = '') => {
      return isEmploymentHistory ? `../../${route}` : `../${route}`;
    },
    [isEmploymentHistory]
  );

  const title = useMemo(() => {
    if (isEmploymentHistory) {
      return kind ? `Add ${t(`kinds:${kind}`)} History` : 'Add Employment History';
    }

    return kind ? `Add ${t(`kinds:${kind}`)} Income` : `Add Income`;
  }, [isEmploymentHistory, kind]);

  const handleBack = useCallback(() => {
    if (getValues('kind')) {
      return reset(isEmploymentHistory ? AddEmploymentFormDefaults : AddIncomeFormDefaults(person));
    }

    navigate(navigationRoute());
  }, [getValues, isEmploymentHistory, navigate, navigationRoute, person, reset]);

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
                  navigate(navigationRoute());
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
    [addNotification, application, createIncome, handleSubmit, navigate, navigationRoute, person, reset]
  );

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
              <ContentSection heading={'Income Summary'} expanded={expanded} onExpanded={() => setExpanded(!expanded)}>
                <IncomeSummaryTable
                  incomes={[...(applicantIncomes?.currentIncomes ?? []), ...(applicantIncomes?.previousIncomes ?? [])]}
                />
              </ContentSection>
            </Box>

            <FormProvider {...methods}>
              {shouldDefaultToSecondary && situation === NodifiEnumValuesIncomeSituation.Current && (
                <Alert severity={'warning'} sx={{ width: '100%' }}>
                  This will remove any existing primary income already set.
                </Alert>
              )}
              <IncomeFormMapper kind={kind} applicants={applicants} isPreviousIncome={isPreviousIncome} />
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
            onClick: () => navigate(navigationRoute()),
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
