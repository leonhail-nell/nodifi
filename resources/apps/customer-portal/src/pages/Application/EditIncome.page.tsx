import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import {
  DeleteDialog,
  EditIncomeContent,
  editIncomeFormSchema,
  EditIncomeFormSchemaType,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicant,
  useDeleteIncome,
  useIncome,
  useIncomes,
  useModal,
  useNotifications,
  useUpdateIncome,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const EditIncome = () => {
  const { applicationId, personId, incomeId } = useParams();
  const { data } = useApplicant(applicationId, personId, { useErrorBoundary: true });
  const {
    data: income,
    isSuccess,
    isFetching,
  } = useIncome(applicationId, personId, incomeId, { useErrorBoundary: true });
  const { data: applicantIncomes } = useIncomes(applicationId, personId, { useErrorBoundary: true });
  const { mutate: updateIncome, isPending: updateIncomeIsLoading } = useUpdateIncome();
  const { mutate: deleteIncome } = useDeleteIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);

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
  const { control, watch, handleSubmit } = methods;

  const kind = watch('kind');
  const situation = watch('situation');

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

  const handleSave = useCallback(() => {
    if (!applicationId || !personId || !incomeId) return;

    handleSubmit(
      (data) => {
        updateIncome(
          { application: applicationId, person: personId, income: incomeId, data },
          {
            onSuccess: () => {
              addNotification({ title: 'Successfully income updated', severity: 'success' });
              navigate(paths.applications.application.individual.income.person.href(applicationId, personId));
            },
            onError: () => {
              addNotification({ title: 'Failed to edit employment', severity: 'error' });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [applicationId, personId, incomeId, handleSubmit, updateIncome, addNotification, navigate]);

  const handleDeleteIncome = useCallback(() => {
    if (!applicationId || !personId || !incomeId) return;

    deleteIncome(
      { application: applicationId, person: personId, income: incomeId },
      {
        onSuccess: () => {
          close();
          navigate(paths.applications.application.individual.income.person.href(applicationId, personId));
        },
        onError: () => {
          addNotification({ title: 'Failed to delete income', severity: 'error' });
        },
      }
    );
  }, [addNotification, applicationId, close, deleteIncome, incomeId, navigate, personId]);

  if (!applicationId || !personId) {
    return null;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={paths.applications.application.individual.income.person.href(applicationId, personId)} />

        <PageTitle title={title} subtitle={applicantIncomes?.name} />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        <FormProvider {...methods}>
          <EditIncomeContent
            control={control}
            applicantIncomes={applicantIncomes}
            showDuplicatePrimaryWarning={showDuplicatePrimaryWarning}
          />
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
          onClick: handleSave,
          buttonProps: {
            loading: updateIncomeIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(paths.applications.application.individual.income.person.href(applicationId, personId)),
        }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: { variant: 'text', color: 'error', startIcon: <DeleteOutlined /> },
          onClick: open,
        }}
      />
    </PageContainer>
  );
};

export default EditIncome;
