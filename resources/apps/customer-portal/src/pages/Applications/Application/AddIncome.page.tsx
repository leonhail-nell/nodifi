import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import {
  AddIncomeContent,
  AddIncomeFormDefaults,
  editIncomeFormSchema,
  EditIncomeFormSchemaType,
  IncomeTypeSelector,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationType,
  useCreateIncome,
  useIncomes,
  useNavigation,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { subDays } from 'date-fns';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useLocation, useNavigate, useParams } from 'react-router';

const AddIncome = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { application, person } = useValidatedParams(['application', 'person']);
  const { structure, node } = useParams();
  const { isBusiness, isIndividualForBusiness } = useApplicationType();
  const { data: applicantIncomes } = useIncomes(application, person, { throwOnError: true });
  const { mutate: createIncome, isPending: createIncomeIsLoading } = useCreateIncome();
  const location = useLocation();

  const navigateBack = useCallback(() => {
    if ((isBusiness || isIndividualForBusiness) && structure && node) {
      return navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.href(
              application,
              structure,
              node,
              person
            )
          : paths.applications.application.business.entities.structure.node.income.person.href(
              application,
              structure,
              node,
              person
            )
      );
    }
    return navigate(paths.applications.application.individual.income.person.href(application, person));
  }, [application, isBusiness, isIndividualForBusiness, node, person, structure, navigate]);

  const { setNavigation, backNavigationLabel, onBackNavigation } = useNavigation({
    onNavigate: navigateBack,
    navigateLabel: 'Income Details',
  });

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
    defaultValues: AddIncomeFormDefaults(person, shouldDefaultToSecondary),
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

  const clearSelectedKindValue = useCallback(() => {
    setValue('kind', '');
    setNavigation({
      onNavigate: navigateBack,
      navigateLabel: 'Income Details',
    });
  }, [navigateBack, setValue, setNavigation]);

  const handleSelect = useCallback(
    (kind: string) => {
      setValue('kind', kind);
      setNavigation({
        onNavigate: clearSelectedKindValue,
        navigateLabel: 'Back',
      });

      if (earliestIncomeStartDate && !location.state?.isMissingIncomePeriod) {
        setValue('individualIncome.endDate', earliestIncomeStartDate);
      }
    },
    [clearSelectedKindValue, earliestIncomeStartDate, location.state?.isMissingIncomePeriod, setNavigation, setValue]
  );

  const handleSave = useCallback(() => {
    if (!application || !person) return;

    handleSubmit(
      (data) => {
        createIncome(
          { application, person, data },
          {
            onSuccess: () => {
              addNotification({ title: 'Successfully income added', severity: 'success' });
              navigateBack();
            },
            onError: () => {
              addNotification({ title: 'Failed to add income', severity: 'error' });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, application, createIncome, handleSubmit, navigateBack, person]);

  useEffect(() => {
    if (location.state?.isMissingIncomePeriod) {
      setValue('individualIncome.startDate', location.state.startDate ? new Date(location.state.startDate) : null);
      setValue('individualIncome.endDate', location.state.endDate ? new Date(location.state.endDate) : null);
      setValue('situation', location.state.situation);
    }
  }, [location, setValue]);

  return (
    <PageContainer size={kind ? 'lg' : 'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Add Income'}
          subtitle={applicantIncomes?.name}
        />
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
            onClick: navigateBack,
          }}
        />
      )}
    </PageContainer>
  );
};

export default AddIncome;
