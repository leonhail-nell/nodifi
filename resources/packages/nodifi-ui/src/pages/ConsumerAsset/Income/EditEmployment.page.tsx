import {
  ContentSection,
  DeleteDialog,
  EmploymentHistoryFormMapper,
  IncomeSummaryTable,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { Modal } from '@/constants';
import {
  useApplicant,
  useApplicationType,
  useDeleteIncome,
  useIncome,
  useIncomes,
  useModal,
  useUpdateIncome,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { EditIncomeFormSchemaType, editIncomeFormSchema } from '@/schemas';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Box } from '@mui/material';
import { t } from 'i18next';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditEmployment = () => {
  const { application, person, income: incomeId } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data: income, isSuccess, isFetching } = useIncome(application, person, incomeId, { useErrorBoundary: true });
  const { data: incomes } = useIncomes(application, person);
  const { data } = useApplicant(application, person, { useErrorBoundary: true });
  const { mutate: updateIncome, isLoading: updateIncomeIsLoading } = useUpdateIncome();
  const { mutate: deleteIncome } = useDeleteIncome();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const [expanded, setExpanded] = useState(true);

  const methods = useForm<EditIncomeFormSchemaType>({
    resolver: zodResolver(editIncomeFormSchema),
    defaultValues: {
      kind: '',
      situation: NodifiEnumValuesIncomeSituation.Previous,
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

  const title = useMemo(() => {
    return kind ? `Edit ${t(`kinds:${kind}`)} History` : 'Edit Employment History';
  }, [kind]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !person || !incomeId) return;

      handleSubmit(
        (data) => {
          updateIncome(
            { application, person, income: incomeId, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully income added', severity: 'success' });

                if (resetForm) {
                  navigate('../create');
                } else {
                  navigate('../');
                }
              },
              onError: () => {
                addNotification({ title: 'Failed to add employment history', severity: 'error' });
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, application, handleSubmit, incomeId, navigate, person, updateIncome]
  );

  const handleDeleteIncome = useCallback(() => {
    if (!application || !person || !incomeId) return;

    deleteIncome(
      { application, person, income: incomeId },
      {
        onSuccess: () => {
          close();
          navigate('../..');
        },
        onError: () => {
          addNotification({ title: 'Failed to delete employment history', severity: 'error' });
        },
      }
    );
  }, [addNotification, application, close, deleteIncome, incomeId, navigate, person]);

  return (
    <>
      <PageContainer size={'lg'} disableGutters={false}>
        <PageHeader>
          <NavigationBack to={'../..'} />

          <PageTitle title={title} subtitle={data?.name} subtitleProps={{ textTransform: 'capitalize' }}></PageTitle>
        </PageHeader>

        <PageContent isLoading={isFetching}>
          <Box marginBottom={2}>
            <ContentSection heading="Income Summary" expanded={expanded} onExpanded={() => setExpanded(!expanded)}>
              <IncomeSummaryTable incomes={[...(incomes?.currentIncomes ?? []), ...(incomes?.previousIncomes ?? [])]} />
            </ContentSection>
          </Box>

          <FormProvider {...methods}>
            <EmploymentHistoryFormMapper kind={kind} />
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
            buttonProps: { loading: updateIncomeIsLoading },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate('../..'),
          }}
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
    </>
  );
};
