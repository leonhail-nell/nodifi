import { zodResolver } from '@hookform/resolvers/zod';
import { Button, ButtonGroup, ListItemText, Menu, MenuItem, Stack } from '@mui/material';
import { ArrowDropDownIcon } from '@mui/x-date-pickers';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  CalculatorsEnumsCalculatorType,
  EnablementEnumsComplianceDocumentType,
  TypeOfEnumsLenderSlug,
} from '@nodifi/types';
import {
  AmortisationCalculator,
  AmortisationCalculatorFormSchemaType,
  ApplicationQuotePreferenceType,
  ApplicationQuoteSetPreferencesDrawer,
  ApplicationQuoteUpdateLoanDetailsDrawer,
  CalculatorProductTypes,
  EditLoanCalculatorFormDefaults,
  EditPurchasesPromptDialog,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SplitButton,
  StructuredPaymentPeriodsRequest,
  UnableToSetLenderDialog,
  amortisationCalculatorFormSchema,
  useAmortisationCalculator,
  useApplication,
  useApplicationQuote,
  useApplicationType,
  useDownloadAmortisationCalculator,
  useDownloadRepaymentSchedule,
  useGetAmortisationCalculator,
  useModal,
  useNotifications,
  useStoreAmortisationCalculator,
  useStructuredPaymentPeriods,
} from '@nodifi/ui';
import { calculatorProductType, isLender } from '@nodifi/utils';
import currency from 'currency.js';
import { MouseEvent, useCallback, useMemo, useState } from 'react';
import { useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const EditLoanCalculator = () => {
  const { application: applicationId, quote: id } = useParams();
  const { data: application } = useApplication(applicationId);
  const { data: applicationQuote, isSuccess: isApplicationQuoteSuccess } = useApplicationQuote(applicationId, id, {
    throwOnError: true,
  });
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [lender, setLender] = useState<TypeOfEnumsLenderSlug | null>(null);
  const [preferenceType, setPreferenceType] = useState<ApplicationQuotePreferenceType>('primary');
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { mutate: storeAmortisationCalculator, isPending: storeAmortisationCalculatorIsLoading } =
    useStoreAmortisationCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(formData);
  const { mutate: downloadCsv } = useDownloadAmortisationCalculator();
  const { mutate: downloadPdf } = useDownloadRepaymentSchedule();
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);
  const {
    data: storedCalculator,
    isSuccess: storedCalculatorIsSuccess,
    isPending: storedCalculatorIsFetching,
  } = useGetAmortisationCalculator(applicationId, applicationQuote?.loanCalculator?.id);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const [openPreferencesModal] = useModal(Modal.ApplicationQuotePreferencesDrawer);
  const [openUpdateLoanDetailsDrawer] = useModal(Modal.QuoteUpdateLoanDetailsDrawer);
  const [, closeUnableToSetLenderDialog, isUnableToSetLenderDialogOpen] = useModal(Modal.UnableToSetLenderDialog);
  const [, closeEditPurchasesPromptDialog, isEditPurchasesPromptDialogOpen] = useModal(Modal.EditPurchasesPromptDialog);
  const [splitLoader, setSplitLoader] = useState(false);
  const { isIndividualForBusiness, isIndividualNotForBusiness, isBusiness } = useApplicationType();

  const methods = useForm<AmortisationCalculatorFormSchemaType>({
    resolver: zodResolver(amortisationCalculatorFormSchema),
    mode: 'onBlur',
    defaultValues: EditLoanCalculatorFormDefaults,
    ...(storedCalculatorIsSuccess && { values: storedCalculator }),
  });
  const { handleSubmit, reset, getValues, watch, control } = methods;

  const [
    gstFreeAmount,
    purchaseAmount,
    purchaseAmountExGst,
    cashDeposit,
    tradeInAmount,
    payoutAmount,
    financedPolicies,
    productType,
  ] = useWatch({
    control,
    name: [
      'gstFreeAmount',
      'purchaseAmount',
      'purchaseAmountExGst',
      'cashDeposit',
      'tradeInAmount',
      'payoutAmount',
      'financedPolicies',
      'type',
    ],
  });

  const amountRequired = useMemo(
    () =>
      currency(
        Number(purchaseAmount) -
          Number(cashDeposit) -
          Number(tradeInAmount) +
          Number(payoutAmount) +
          Number(financedPolicies) +
          Number(gstFreeAmount)
      ),
    [cashDeposit, financedPolicies, payoutAmount, purchaseAmount, tradeInAmount, gstFreeAmount]
  );

  const isCalculatorInvalid = useMemo(
    () =>
      (calculatorProductType(productType) === CalculatorProductTypes.consumer && isBusiness) ||
      (calculatorProductType(productType) === CalculatorProductTypes.consumer && isIndividualForBusiness) ||
      (calculatorProductType(productType) === CalculatorProductTypes.commercial && isIndividualNotForBusiness),
    [isIndividualForBusiness, isIndividualNotForBusiness, isBusiness, productType]
  );

  const quotePurchaseValues = useMemo(() => {
    return {
      gstFreeAmount: currency(Number(gstFreeAmount)).format(),
      purchaseAmount: currency(Number(purchaseAmount)).format(),
      purchaseAmountExGst: currency(Number(purchaseAmountExGst)).format(),
      cashDeposit: currency(Number(cashDeposit)).format(),
      tradeInAmount: currency(Number(tradeInAmount)).format(),
      payoutAmount: currency(Number(payoutAmount)).format(),
      amountRequired: amountRequired.format(),
      type: productType,
    };
  }, [
    cashDeposit,
    gstFreeAmount,
    payoutAmount,
    purchaseAmount,
    purchaseAmountExGst,
    tradeInAmount,
    amountRequired,
    productType,
  ]);

  const handleCalculate = useCallback(() => {
    handleSubmit(
      (data) => {
        setFormData(data);
        reset(data, { keepValues: false });
      },
      (errors) => console.error('Form errors: ', errors)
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
          onError: () => {
            setSplitLoader(false);
            addNotification({
              title: 'Failed to save loan calculator',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, applicationId, applicationQuote, getValues, storeAmortisationCalculator]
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

    setSplitLoader(true);
    handleDrawerSave(() => {
      downloadCsv(
        { application: applicationId, calculator: applicationQuote?.loanCalculator?.id },
        {
          onSettled: () => setSplitLoader(false),
          onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
        }
      );
    });
  }, [addNotification, applicationId, applicationQuote?.loanCalculator?.id, downloadCsv, handleDrawerSave]);

  const handleExportPdf = useCallback(() => {
    if (!applicationId) return;

    setSplitLoader(true);
    handleDrawerSave(() => {
      downloadPdf(
        { application: applicationId, calculator: applicationQuote?.loanCalculator?.id },
        {
          onSettled: () => setSplitLoader(false),
          onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
        }
      );
    });
  }, [addNotification, applicationId, applicationQuote?.loanCalculator?.id, downloadPdf, handleDrawerSave]);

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

  const exportSubActions = useMemo(
    () => [
      {
        title: 'Export PDF',
        onClick: handleExportPdf,
      },
    ],
    [handleExportPdf]
  );

  if (!storedCalculatorIsSuccess || !isApplicationQuoteSuccess) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack label="Quotes" to={paths.applications.application.quotes.href(applicationId)} />
          }
          title="Loan Calculator"
          endAdornment={
            <Stack direction="row" spacing={1}>
              <SplitButton
                variant={'light'}
                buttonText={'Export CSV'}
                buttonProps={{
                  onClick: handleExportCsv,
                  loading: splitLoader,
                }}
                actions={exportSubActions}
                sx={{ alignSelf: 'start' }}
              />
              <ButtonGroup
                variant="contained"
                color="primary"
                disabled={!!application?.applicationUserContext?.isEditApplicationDisabled}
              >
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
            loading: storeAmortisationCalculatorIsLoading && !splitLoader,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
        }}
      />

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
        isApplicationInvalidForUpdate={isCalculatorInvalid}
        productType={productType}
        otherLenderName={otherLenderName}
        preferenceType={preferenceType}
        preferenceFor={application?.complianceDocumentType ?? EnablementEnumsComplianceDocumentType.Cpdd}
        onSave={handleDrawerSave}
      />

      <ApplicationQuoteUpdateLoanDetailsDrawer
        lender={lender}
        isApplicationInvalidForUpdate={isCalculatorInvalid}
        productType={productType}
        otherLenderName={otherLenderName}
        isSaving={storeAmortisationCalculatorIsLoading}
        onSave={handleDrawerSave}
      />

      <UnableToSetLenderDialog
        open={isUnableToSetLenderDialogOpen}
        productType={productType}
        title={'Unable to Set Lender'}
        onClose={closeUnableToSetLenderDialog}
      />

      <EditPurchasesPromptDialog
        open={isEditPurchasesPromptDialogOpen}
        purchaseRelevantValues={quotePurchaseValues}
        title={'Edit Purchases'}
        onClose={closeEditPurchasesPromptDialog}
      />
    </PageContainer>
  );
};

export default EditLoanCalculator;
