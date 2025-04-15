import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Alert, Box, Stack } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useMatch, useNavigate, useParams } from 'react-router-dom';
import {
  ContentSection,
  DeleteDialog,
  IncomeFormMapper,
  IncomeSummaryTable,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../components';
import { Modal } from '../../../constants';
import {
  useApplicant,
  useApplicants,
  useApplicationType,
  useDeleteIncome,
  useIncome,
  useIncomes,
  useModal,
  useUpdateIncome,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditIncomeFormSchemaType, editIncomeFormSchema } from '../../../schemas';

export const EditIncome = () => {
  const isIndividualIncomeHistory = useMatch('/v2/applications/:application/individual/income/:income/employment/*');
  const isBusinessIncomeHistory = useMatch('/v2/applications/:application/individual/income/:income/employment/*');
  const isCommercialIncomeHistory = useMatch('/v2/applications/:application/individual/income/:income/employment/*');

  const isEmploymentHistory = useMemo(
    () => isIndividualIncomeHistory || isBusinessIncomeHistory || isCommercialIncomeHistory,
    [isIndividualIncomeHistory, isBusinessIncomeHistory, isCommercialIncomeHistory]
  );

  const { application, person, income: incomeId } = useParams();
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data: income, isSuccess, isFetching } = useIncome(application, person, incomeId, { useErrorBoundary: true });
  const { data: applicantIncomes } = useIncomes(application, person, { useErrorBoundary: true });
  const { mutate: updateIncome, isLoading: updateIncomeIsLoading } = useUpdateIncome();
  const { mutate: deleteIncome } = useDeleteIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });
  const [expanded, setExpanded] = useState(true);

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: {
      kind: '',
      situation: NodifiEnumValuesIncomeSituation.Current,
      individualIncomeDetails: {
        incomeAmount: '',
        incomePeriod: null,
        noIncomeReason: null,
        additionalComments: '',
        otherBenefitDescription: '',
      },
      individualIncome: {
        startDate: null,
        endDate: null,
        onProbation: null,
        employmentStatus: null,
        jobTitle: '',
      },
      individualIncomeBusinessDetails: {
        businessName: '',
        natureOfBusiness: '',
        abn: '',
        gstRegistered: null,
        gstDateRegistered: null,
        address: {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
      },
      individualIncomeEmployerDetails: {
        employerName: '',
        abn: '',
        natureOfBusiness: '',
        address: {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
        contactPerson: {
          name: '',
          landline: '',
          directMobile: '',
        },
        baseSalary: {
          netStandardPay: '',
          incomePeriod: null,
          grossAnnualIncome: '',
        },
        additionalPackageElements: {
          overtimePay: '',
          bonus: '',
          commission: '',
          workAllowance: '',
        },
      },
      individualIncomeBaseSalary: {
        netStandardPay: '',
        incomePeriod: null,
        grossAnnualIncome: '',
        netMonthlyAmount: '',
      },
      individualIncomeAdditionalPackage: {
        overtimePay: '',
        bonus: '',
        commission: '',
        workAllowance: '',
      },
      propertyAddress: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: undefined,
      },
      individualIncomeRentalAssetDetails: {
        assignedTo: [],
        assetValue: '',
        ownedOutright: null,
        liabilityDetails: [],
      },
      incomeSplit: {
        splitRentalIncome: null,
        primaryPerson: {
          amount: '',
          percentage: '',
        },
      },
    },
    ...(isSuccess && { values: income }),
    mode: 'onBlur',
  });
  const { watch, handleSubmit } = methods;

  const kind = watch('kind');
  const situation = watch('situation');
  const isPreviousIncome = useMemo(() => situation === NodifiEnumValuesIncomeSituation.Previous, [situation]);

  const navigationRoute = useCallback(
    (route: string = '') => {
      return isEmploymentHistory ? `../../${route}` : `../${route}`;
    },
    [isEmploymentHistory]
  );

  const title = useMemo(() => {
    const kindName = t(`kinds:${kind}`);
    return situation === NodifiEnumValuesIncomeSituation.Previous ? `Edit ${kindName} History` : `Edit ${kindName}`;
  }, [kind, situation]);

  const showDuplicatePrimaryWarning = useMemo(
    () =>
      situation === NodifiEnumValuesIncomeSituation.Current &&
      data?.currentIncomes &&
      data?.currentIncomes.filter(
        (data: App.ApplicationForms.Incomes.Data.Responses.IncomeData) =>
          incomeId !== data.id && data.situation === NodifiEnumValuesIncomeSituation.Current
      ).length > 0,
    [data?.currentIncomes, incomeId, situation]
  );

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !person || !incomeId) return;

      handleSubmit(
        (data) => {
          updateIncome(
            { application, person, income: incomeId, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully income updated', severity: 'success' });

                if (resetForm) {
                  navigate(navigationRoute('create'));
                } else {
                  navigate(navigationRoute());
                }
              },
              onError: () => {
                addNotification({ title: 'Failed to edit employment', severity: 'error' });
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [application, person, incomeId, handleSubmit, updateIncome, addNotification, navigate, navigationRoute]
  );

  const handleDeleteIncome = useCallback(() => {
    if (!application || !person || !incomeId) return;

    deleteIncome(
      { application, person, income: incomeId },
      {
        onSuccess: () => {
          close();
          navigate(navigationRoute());
        },
        onError: () => {
          addNotification({ title: 'Failed to delete income', severity: 'error' });
        },
      }
    );
  }, [addNotification, application, close, deleteIncome, incomeId, navigate, navigationRoute, person]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={navigationRoute()} />

        <PageTitle title={title} subtitle={applicantIncomes?.name} subtitleProps={{ textTransform: 'capitalize' }} />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        <Box marginBottom={2}>
          <ContentSection heading="Income Summary" expanded={expanded} onExpanded={() => setExpanded(!expanded)}>
            <IncomeSummaryTable
              incomes={[...(applicantIncomes?.currentIncomes ?? []), ...(applicantIncomes?.previousIncomes ?? [])]}
            />
          </ContentSection>
        </Box>

        <FormProvider {...methods}>
          <Stack spacing={2}>
            {showDuplicatePrimaryWarning && (
              <Alert severity={'warning'} sx={{ width: '100%' }}>
                This will remove any existing primary income already set.
              </Alert>
            )}
            <IncomeFormMapper kind={kind} applicants={applicants} isPreviousIncome={isPreviousIncome} />
          </Stack>
        </FormProvider>
      </PageContent>

      <DeleteDialog
        onDelete={handleDeleteIncome}
        onClose={close}
        onCancel={close}
        open={isOpen}
        title={'Delete Income?'}
        description={`Are you sure you want to delete the income`}
      />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: updateIncomeIsLoading,
          },
        }}
        secondaryAction={{ text: 'Cancel', onClick: () => navigate(navigationRoute()) }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: { variant: 'text', color: 'error', startIcon: <DeleteOutlined /> },
          onClick: open,
        }}
        {...(!isCommercialLending && {
          quaternaryAction: {
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: updateIncomeIsLoading },
          },
        })}
      />
    </PageContainer>
  );
};
