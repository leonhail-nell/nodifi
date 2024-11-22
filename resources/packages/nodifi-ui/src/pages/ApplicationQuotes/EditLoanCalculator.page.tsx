import {
  AmortisationCalculator,
  ApplicationQuotePreferenceType,
  ApplicationQuoteSetPreferencesDrawer,
  ApplicationQuoteUpdateLoanDetailsDrawer,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { AmortisationCalculatorType, Modal } from '@/constants';
import {
  StructuredPaymentPeriodsRequest,
  useAmortisationCalculator,
  useApplication,
  useApplicationQuote,
  useDownloadAmortisationCalculator,
  useGetAmortisationCalculator,
  useModal,
  useStoreAmortisationCalculator,
  useStructuredPaymentPeriods,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { AmortisationCalculatorFormSchemaType, amortisationCalculatorFormSchema } from '@/schemas';
import {
  CalculatorsEnumsCalculatorType,
  EnablementEnumsComplianceDocumentType,
  EnumsFinancialMethod,
  TypeOfEnumsLenderSlug,
} from '@/types/enums';
import { isLender } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, ButtonGroup, ListItemText, Menu, MenuItem, Stack } from '@mui/material';
import { ArrowDropDownIcon } from '@mui/x-date-pickers';
import { MouseEvent, useCallback, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditLoanCalculator = () => {
  const { application: applicationId, quote: id } = useParams();
  const { data: application } = useApplication(applicationId);
  const { data: applicationQuote, isSuccess: isApplicationQuoteSuccess } = useApplicationQuote(applicationId, id, {
    useErrorBoundary: true,
  });
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [lender, setLender] = useState<TypeOfEnumsLenderSlug | null>(null);
  const [preferenceType, setPreferenceType] = useState<ApplicationQuotePreferenceType>('primary');
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { mutate: storeAmortisationCalculator, isLoading: storeAmortisationCalculatorIsLoading } =
    useStoreAmortisationCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(formData);
  const { mutate: downloadCsv, isLoading: downloadCsvIsLoading } = useDownloadAmortisationCalculator();
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);
  const {
    data: storedCalculator,
    isSuccess: storedCalculatorIsSuccess,
    isFetching: storedCalculatorIsFetching,
  } = useGetAmortisationCalculator(applicationId, applicationQuote?.loanCalculator?.id);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const [openPreferencesModal] = useModal(Modal.ApplicationQuotePreferencesDrawer);
  const [openUpdateLoanDetailsDrawer] = useModal(Modal.QuoteUpdateLoanDetailsDrawer);

  const methods = useForm<AmortisationCalculatorFormSchemaType>({
    resolver: zodResolver(amortisationCalculatorFormSchema),
    mode: 'onBlur',
    defaultValues: {
      name: 'Loan Calculator',
      lender: null,
      otherLenderName: '',
      type: AmortisationCalculatorType.ChattelMortgageSSA,
      estimatedSettlementDate: new Date(),
      purchaseAmount: '',
      cashDeposit: '',
      tradeInAmount: '',
      payoutAmount: '',
      paymentTerms: 'In Arrears',
      term: '60',
      paymentFrequency: 'Monthly',
      wholesaleRate: '6.00',
      fuelEfficient: false,
      isCarLoan: false,
      isGstExempt: false,
      gstFreeAmount: '',
      loanReason: '',
      lctApplies: false,
      purchaseAmountExGst: '',
      balloon: {
        method: EnumsFinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      upfrontFees: '',
      financedFees: '',
      monthlyFee: '',
      brokerage: {
        method: EnumsFinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      regularRepaymentAdjustment: '',
      itcApplies: false,
      structuredPayments: [],
      notes: '',
    },
    ...(storedCalculatorIsSuccess && { values: storedCalculator }),
  });
  const { handleSubmit, reset, setValue, getValues, watch } = methods;

  const handleCalculate = useCallback(() => {
    handleSubmit(
      (data) => {
        // Clear the regular repayment adjustment when we run a new calculation so it doesn't break results
        setFormData({
          ...data,
          regularRepaymentAdjustment: '',
        });

        reset(
          {
            ...data,
            regularRepaymentAdjustment: '',
          },
          { keepValues: false }
        );
      },
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit, reset]);

  const handleSave = useCallback(() => {
    if (!applicationId) return;

    storeAmortisationCalculator(
      {
        application: applicationId,
        calculator: applicationQuote?.loanCalculator?.id,
        type: CalculatorsEnumsCalculatorType.AmortisationCalculator,
        input: getValues(),
      },
      {
        onSuccess: () => {
          addNotification({
            title: 'Loan calculator saved.',
            severity: 'success',
          });

          navigate('..');
        },
        onError: () =>
          addNotification({
            title: 'Failed to save loan calculator',
            severity: 'error',
          }),
      }
    );
  }, [addNotification, applicationId, applicationQuote, getValues, storeAmortisationCalculator, navigate]);

  const handleDrawerSave = useCallback(
    (onSuccess?: () => void) => {
      if (!applicationId) {
        addNotification({
          title: 'Application context is missing',
          severity: 'error',
        });

        return;
      }

      storeAmortisationCalculator(
        {
          application: applicationId,
          calculator: applicationQuote?.loanCalculator?.id,
          type: CalculatorsEnumsCalculatorType.AmortisationCalculator,
          input: getValues(),
        },
        {
          onSuccess,
          onError: () =>
            addNotification({
              title: 'Failed to save loan calculator',
              severity: 'error',
            }),
        }
      );
    },
    [addNotification, applicationId, applicationQuote, getValues, storeAmortisationCalculator]
  );

  const handleSetRegularRepayment = useCallback(
    (regularRepayment: string) => {
      setValue('regularRepaymentAdjustment', regularRepayment);

      handleSubmit(
        (data) => {
          setFormData(data);
          handleSave();
          reset(data, { keepValues: false });
        },
        (errors) => console.warn('Form errors:', errors)
      )();
    },
    [handleSave, handleSubmit, reset, setValue]
  );

  const handleOpenMenu = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      setAnchorEl(e.currentTarget);
    },
    [setAnchorEl]
  );

  const handleCloseMenu = useCallback(() => {
    setAnchorEl(null);
  }, [setAnchorEl]);

  const handleExportCsv = useCallback(async () => {
    if (!applicationId) return;

    downloadCsv(
      { application: applicationId, calculator: applicationQuote?.loanCalculator?.id },
      {
        onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
      }
    );
  }, [addNotification, applicationId, applicationQuote, downloadCsv]);

  const watchLender = watch('lender');
  const otherLenderName = watch('otherLenderName');

  const handleModalOpen = useCallback(() => {
    if (application?.isCommercial) {
      openUpdateLoanDetailsDrawer();

      return;
    }

    openPreferencesModal();
    handleCloseMenu();
  }, [application?.isCommercial, handleCloseMenu, openPreferencesModal, openUpdateLoanDetailsDrawer]);

  const handleSetPrimaryPreference = useCallback(() => {
    setPreferenceType('primary');
    if (watchLender && isLender(watchLender)) {
      setLender(watchLender);
      handleModalOpen();
      return;
    }

    setLender(null);
    handleModalOpen();
  }, [watchLender, handleModalOpen]);

  const handleSetSecondaryPreference = useCallback(() => {
    setPreferenceType('secondary');
    if (watchLender && isLender(watchLender)) {
      setLender(watchLender);
      handleModalOpen();
      return;
    }

    setLender(null);
    handleModalOpen();
  }, [watchLender, handleModalOpen]);

  const results = calculatedResults || storedCalculator?.results;

  if (!storedCalculatorIsSuccess || !isApplicationQuoteSuccess) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <>
      <PageContainer size={'xl'} disableGutters={false}>
        <PageHeader>
          <NavigationBack label="Quotes" to=".." />

          <PageTitle
            title="Loan Calculator"
            actions={
              <Stack direction="row" spacing={1}>
                <Button variant="light" onClick={handleExportCsv} disabled={downloadCsvIsLoading}>
                  Export CSV
                </Button>
                <ButtonGroup variant="contained" color="primary">
                  <Button onClick={handleSetPrimaryPreference}>Set Primary Preference</Button>
                  {application?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid && (
                    <Button size="small" onClick={handleOpenMenu}>
                      <ArrowDropDownIcon />
                    </Button>
                  )}
                </ButtonGroup>
              </Stack>
            }
          />
        </PageHeader>

        <PageContent isLoading={storedCalculatorIsFetching}>
          <AmortisationCalculator
            results={results}
            onCalculate={handleCalculate}
            onSetRegularRepayment={handleSetRegularRepayment}
            onSetStructuredPayments={(d) => setStructuredPayments(d)}
            structuredPaymentPeriods={structuredPaymentPeriods}
            isFetching={isFetching}
            isError={isError}
            isQuoteCalculator
            {...methods}
          />
        </PageContent>

        <PageActions
          primaryAction={{
            text: 'Save',
            onClick: handleSave,
            buttonProps: {
              loading: storeAmortisationCalculatorIsLoading,
            },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate('../'),
          }}
        />
      </PageContainer>

      <Menu
        open={Boolean(anchorEl)}
        anchorEl={anchorEl}
        onClose={handleCloseMenu}
        anchorOrigin={{
          vertical: 'bottom',
          horizontal: 'right',
        }}
        transformOrigin={{
          vertical: 'top',
          horizontal: 'right',
        }}
      >
        <MenuItem onClick={handleSetSecondaryPreference}>
          <ListItemText>Set Secondary Preference</ListItemText>
        </MenuItem>
      </Menu>

      <ApplicationQuoteSetPreferencesDrawer
        lender={lender}
        otherLenderName={otherLenderName}
        preferenceType={preferenceType}
        preferenceFor={
          application?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid ? 'bid' : 'cpdd'
        }
        onSave={handleDrawerSave}
      />

      <ApplicationQuoteUpdateLoanDetailsDrawer
        lender={lender}
        otherLenderName={otherLenderName}
        onSave={handleDrawerSave}
      />
    </>
  );
};
