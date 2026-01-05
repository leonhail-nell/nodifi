import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { EquifaxEnumsOrganisationSearchMethod } from '@nodifi/types';
import { useQueryClient } from '@tanstack/react-query';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import {
  BaseDrawer,
  EquifaxApplicationBusinessReport,
  EquifaxApplicationReportHistory,
  EquifaxBusinessReportForm,
  EquifaxReportCard,
} from '../../components';
import { EquifaxTabs, Modal } from '../../constants';
import {
  useCreateApplicationBusinessReport,
  useGetApplicationBusinessReport,
  useGetApplicationEquifaxReports,
  useGetOrganisations,
  useModal,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { EquifaxBusinessReportSearchSchema, EquifaxBusinessReportSearchSchemaType } from '../../schemas';
import { EquifaxThemeProvider } from '../../themes';
import { BaseEquifaxReportDrawer, EquifaxApplyBusinessData } from '../../types';

interface EquifaxBusinessReportDrawerProps extends BaseEquifaxReportDrawer {
  businessData: EquifaxApplyBusinessData;
}

export const EquifaxBusinessReportDrawer = ({
  application,
  availableProducts,
  businessData,
}: EquifaxBusinessReportDrawerProps) => {
  const [tab, setTab] = useState<string>(EquifaxTabs.AvailableReports);
  const [reportId, setReportId] = useState<string>();
  const [searchFormData, setSearchFormData] = useState<EquifaxBusinessReportSearchSchemaType>();
  const [productType, setProductType] = useState<App.Equifax.Data.ProductData | null>();
  const [, close, isOpen] = useModal(Modal.EquifaxBusinessReportDrawer);
  const queryClient = useQueryClient();
  const { addNotification } = useNotifications();
  const { mutate: runBusinessReport } = useCreateApplicationBusinessReport();
  const { data: businessReport } = useGetApplicationBusinessReport(application, reportId);
  const { data: reportData, isSuccess } = useGetApplicationEquifaxReports(application, true, {
    businessId: businessData.id,
  });
  const { data: organisationData, isFetching: isSearching } = useGetOrganisations(
    searchFormData?.searchMethod,
    searchFormData?.searchValue
  );

  const calculatedInitialValues = useMemo(() => {
    if (businessData.acn) {
      return {
        searchValue: businessData.acn,
        searchMethod: EquifaxEnumsOrganisationSearchMethod.Acn,
      };
    } else if (businessData.abn) {
      return {
        searchValue: businessData.abn,
        searchMethod: EquifaxEnumsOrganisationSearchMethod.Abn,
      };
    } else if (businessData.legalEntityName) {
      return {
        searchValue: businessData.legalEntityName,
        searchMethod: EquifaxEnumsOrganisationSearchMethod.EntityName,
      };
    }

    return {
      searchValue: businessData.businessName || '',
      searchMethod: EquifaxEnumsOrganisationSearchMethod.EntityName,
    };
  }, [businessData]);

  const { register, reset, control, handleSubmit, setValue, resetField } =
    useForm<EquifaxBusinessReportSearchSchemaType>({
      resolver: zodResolver(EquifaxBusinessReportSearchSchema),
      defaultValues: {
        searchValue: businessData?.businessName || '',
        searchMethod: EquifaxEnumsOrganisationSearchMethod.EntityName,
      },
      mode: 'onSubmit',
      values: calculatedInitialValues,
    });

  const handleProductSelection = useCallback((product: App.Equifax.Data.ProductData) => {
    setProductType(product);
  }, []);

  const handleClose = useCallback(() => {
    setProductType(undefined);
    setReportId(undefined);
    setSearchFormData(undefined);
    setTab(EquifaxTabs.AvailableReports);
    reset();
    close();
  }, [close, reset]);

  const handleSearch = useCallback(() => {
    handleSubmit((data: EquifaxBusinessReportSearchSchemaType) => {
      setSearchFormData(data);
    })();
  }, [handleSubmit]);

  const handleRunReport = useCallback(
    (organisation: App.Equifax.OrganisationIdentification.DTO.OrganisationData) => {
      if (!productType) {
        addNotification({
          title: 'Please select a product before running the report.',
          severity: 'error',
        });
        return;
      }

      runBusinessReport(
        {
          application,
          businessId: businessData.id,
          product: productType.title,
          organisationName: organisation.organisationName,
          acn: organisation.acn,
          abn: organisation.abn,
        },
        {
          onSuccess: (response: App.Equifax.Data.DTO.BusinessReportData) => {
            setReportId(response.id);
          },
          onError: () => {
            addNotification({
              title: 'Issue running report, please check your selection and try again.',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, application, productType, runBusinessReport, businessData.id]
  );

  const previousReportsLabel = useMemo(
    () => (reportData && reportData.length > 0 ? `Previous Reports (${reportData.length})` : 'Previous Reports'),
    [reportData]
  );

  const handleCurrentTab = useMemo(
    () => ({
      isAvailableReportsTab: tab === EquifaxTabs.AvailableReports,
      isReportHistoryTab: tab === EquifaxTabs.ReportHistory,
    }),
    [tab]
  );

  useEffect(() => {
    if (isSuccess && reportData) {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'insights'] });
    }
  }, [queryClient, application, businessData.id, isSuccess, reportData]);

  return (
    <BaseDrawer
      title={'Equifax Reports'}
      open={isOpen}
      onClose={handleClose}
      disableContentPadding
      secondaryAction={{
        text: 'Close',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
    >
      <Stack display={'flex'} flexDirection={'column'} height={'100%'}>
        <Stack
          direction={'row'}
          justifyContent={'space-between'}
          sx={{
            borderBottom: 1,
            borderColor: 'divider',
            backgroundColor: 'white',
            position: 'sticky',
            top: 0,
            zIndex: 2,
          }}
        >
          <Tabs value={tab} onChange={(_, v) => setTab(v)}>
            <Tab label={'Search'} value={EquifaxTabs.AvailableReports} />
            <Tab label={previousReportsLabel} value={EquifaxTabs.ReportHistory} />
          </Tabs>
        </Stack>

        {handleCurrentTab.isAvailableReportsTab && (
          <Stack
            display={'flex'}
            justifyContent={productType ? 'flex-start' : 'center'}
            padding={productType ? 3 : 6}
            spacing={3}
            flexGrow={1}
          >
            {productType && businessReport ? (
              <EquifaxApplicationBusinessReport businessReport={businessReport} />
            ) : productType ? (
              <EquifaxBusinessReportForm
                control={control}
                productType={productType}
                businessData={businessData}
                handleProductSelection={handleProductSelection}
                handleSearch={handleSearch}
                onRunReport={handleRunReport}
                isSearching={isSearching}
                otherProducts={availableProducts.filter((product) => product.title !== productType.title)}
                setValue={setValue}
                register={register}
                resetField={resetField}
                organisationData={organisationData}
              />
            ) : (
              <Stack spacing={3}>
                <EquifaxThemeProvider>
                  {availableProducts.map((product) => (
                    <EquifaxReportCard key={product.title} product={product} onClick={handleProductSelection} />
                  ))}
                </EquifaxThemeProvider>
              </Stack>
            )}
          </Stack>
        )}

        {handleCurrentTab.isReportHistoryTab && (
          <>
            {reportData && reportData.length > 0 ? (
              <EquifaxApplicationReportHistory application={application} reports={reportData} />
            ) : (
              <Stack padding={3} alignItems={'center'} justifyContent={'center'}>
                <Typography>No previous reports available.</Typography>
              </Stack>
            )}
          </>
        )}
      </Stack>
    </BaseDrawer>
  );
};
