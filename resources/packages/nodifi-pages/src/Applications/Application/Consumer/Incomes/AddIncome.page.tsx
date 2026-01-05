import { zodResolver } from '@hookform/resolvers/zod';
import { Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { InsightsEnumsCurrentPrevious, NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import {
  AddEmploymentFormDefaults,
  AddIncomeContent,
  AddIncomeFormDefaults,
  EditIncomeFormSchemaType,
  IncomeTypeSelector,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  editIncomeFormSchema,
  useApplicant,
  useApplicationType,
  useCreateIncome,
  useIncomes,
  useNotifications,
} from '@nodifi/ui';
import { subDays } from 'date-fns';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useLocation, useMatch, useNavigate, useParams } from 'react-router';

const AddIncome = () => {
  const { application, structure, node, person } = useParams();
  const { isCommercial, isBusiness, isIndividualForBusiness } = useApplicationType();
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');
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

  const { back } = useMemo(() => {
    if (isCommercial) {
      return {
        back: paths.applications.application.commercial.discovery.roleTree.structure.node.income.href(
          application,
          structure,
          node
        ),
      };
    }

    if (isBusiness) {
      return {
        back: paths.applications.application.business.entityStructure.roleTree.structure.node.income.href(
          application,
          structure,
          node
        ),
      };
    }

    if (isIndividualForBusiness && isGuarantorRoutes) {
      return {
        back: paths.applications.application.individual.guarantor.roleTree.structure.node.income.href(
          application,
          structure,
          node
        ),
      };
    }

    return {
      back: paths.applications.application.individual.income.href(application),
    };
  }, [application, structure, node, isCommercial, isBusiness, isGuarantorRoutes, isIndividualForBusiness]);

  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data } = useApplicant(application, person, { throwOnError: true });
  const { data: applicantIncomes } = useIncomes(application, person, { throwOnError: true });
  const { mutate: createIncome, isPending: createIncomeIsLoading } = useCreateIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const location = useLocation();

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
    (kind: string) => {
      setValue('kind', kind);

      if (earliestIncomeStartDate && !location.state?.isMissingIncomePeriod) {
        setValue('individualIncome.endDate', earliestIncomeStartDate);
      }
    },
    [earliestIncomeStartDate, location.state?.isMissingIncomePeriod, setValue]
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

    navigate(back);
  }, [getValues, isEmploymentHistory, navigate, person, reset, back]);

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
                  navigate(back);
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
    [addNotification, application, createIncome, handleSubmit, navigate, person, reset, back]
  );

  useEffect(() => {
    if (!location.state) return;

    setValue(
      'individualIncome.startDate',
      location.state.firstReported ? new Date(location.state.firstReported) : null
    );

    if (location.state.status !== InsightsEnumsCurrentPrevious.Current) {
      setValue('individualIncome.endDate', location.state.lastReported ? new Date(location.state.lastReported) : null);
    }

    if (location.state.isMissingIncomePeriod) return;

    setValue('individualIncomeEmployerDetails.employerName', location.state.name ?? '');
    setValue('individualIncome.jobTitle', location.state.occupation ?? '');
    setValue('situation', location.state.status ?? '');
    setValue(
      'kind',
      ['SELF EMPLOYED', 'SELFEMPLOYED', 'SELF'].includes(location.state.name)
        ? NodifiEnumKindsIncome.SelfEmployed
        : NodifiEnumKindsIncome.PAYGEmployment
    );
  }, [location, setValue]);

  return (
    <PageContainer size={kind ? 'xl' : 'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack onClick={handleBack} />}
          title={title}
          subtitle={
            <Typography variant={'h3'} color={'text.secondary'} sx={{ textTransform: 'capitalize' }}>
              {data?.name}
            </Typography>
          }
        ></PageTitle>
      </PageHeader>

      <PageContent>
        {!kind ? (
          <IncomeTypeSelector onSelected={(item) => handleSelect(item.id)} />
        ) : (
          <FormProvider {...methods}>
            <AddIncomeContent
              control={control}
              applicantIncomes={applicantIncomes}
              shouldDefaultToSecondary={shouldDefaultToSecondary}
              onSelect={handleSelect}
            />
          </FormProvider>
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
            onClick: () => navigate(back),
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

export default AddIncome;
