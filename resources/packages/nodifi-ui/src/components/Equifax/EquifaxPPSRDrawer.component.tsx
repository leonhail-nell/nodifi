import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import {
  EquifaxEnumsCollateralClass,
  EquifaxEnumsSearchMethod,
  EquifaxEnumsSerialNumberType,
  TypeOfEquifaxEnumsCollateralClass,
  TypeOfEquifaxEnumsSerialNumberType,
} from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { EquifaxTabs, Modal } from '../../constants';
import {
  useCreateApplicationPpsrReport,
  useGetApplicationEquifaxReports,
  useGetApplicationPpsrReport,
  useModal,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { EquifaxPPSRSearchSchema, EquifaxPPSRSearchSchemaType } from '../../schemas';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { EquifaxApplicationPPSRReport } from './EquifaxApplicationPPSRReport.component';
import { EquifaxApplicationReportHistory } from './EquifaxApplicationReportHistory.component';

type EquifaxPPSRDrawerProps = {
  application?: string;
  collateralClass: TypeOfEquifaxEnumsCollateralClass;
  identifier?: string;
  identifierType: TypeOfEquifaxEnumsSerialNumberType;
};

export const EquifaxPPSRDrawer = ({
  application,
  collateralClass,
  identifier,
  identifierType,
}: EquifaxPPSRDrawerProps) => {
  const [tab, setTab] = useState<string>(EquifaxTabs.AvailableReports);
  const [, close, isOpen] = useModal(Modal.EquifaxPPSRDrawer);
  const [reportId, setReportId] = useState<string>();

  const { data: ppsrReport } = useGetApplicationPpsrReport(application, reportId);
  const { data: reportData } = useGetApplicationEquifaxReports(application);
  const { addNotification } = useNotifications();

  const methods = useForm<EquifaxPPSRSearchSchemaType>({
    resolver: zodResolver(EquifaxPPSRSearchSchema),
    defaultValues: {
      searchMethod: EquifaxEnumsSearchMethod.SerialNumber,
      collateralClass: EquifaxEnumsCollateralClass.MotorVehicle,
      numberType: EquifaxEnumsSerialNumberType.Vin,
      validateVIN: false,
    },
    mode: 'onBlur',
    values: {
      searchMethod: EquifaxEnumsSearchMethod.SerialNumber,
      collateralClass: collateralClass,
      numberType: identifierType,
      searchTerm: identifier ?? '',
      validateVIN: false,
    },
  });

  const { mutate: createApplicationPpsrReport } = useCreateApplicationPpsrReport();

  const handleRunReport = useCallback(
    (values: EquifaxPPSRSearchSchemaType) => {
      const { searchMethod } = values;

      createApplicationPpsrReport(
        searchMethod === EquifaxEnumsSearchMethod.SerialNumber
          ? {
              application,
              ...values,
            }
          : {
              application,
              searchMethod: searchMethod,
              searchTerm: values.searchTerm,
            },
        {
          onSuccess: (response: App.Equifax.Data.Responses.PpsrEquifaxReportData) => {
            setReportId(response.id);
          },
          onError: () => {
            addNotification({
              title: 'Issue running report, please check your details and try again.',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, createApplicationPpsrReport, application]
  );

  const handleResetReportState = useCallback(() => {
    setReportId(undefined);
  }, []);

  const handleClose = useCallback(() => {
    setReportId(undefined);
    setTab(EquifaxTabs.AvailableReports);
    close();
  }, [close]);

  const previousReportsLabel = useMemo(
    () => (reportData && reportData.length > 0 ? `Previous Reports (${reportData.length})` : 'Previous Reports'),
    [reportData]
  );

  return (
    <BaseDrawer
      title={'Equifax PPSR Search'}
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
          display={'flex'}
        >
          <Tabs value={tab} onChange={(_, v) => setTab(v)}>
            <Tab label={'Search'} value={EquifaxTabs.AvailableReports} />
            <Tab label={previousReportsLabel} value={EquifaxTabs.ReportHistory} />
          </Tabs>
        </Stack>
        {tab === EquifaxTabs.AvailableReports ? (
          <Stack padding={3} flexGrow={1}>
            <FormProvider {...methods}>
              <EquifaxApplicationPPSRReport
                ppsrReport={ppsrReport}
                handleReportRun={handleRunReport}
                handleResetReportState={handleResetReportState}
              />
            </FormProvider>
          </Stack>
        ) : reportData && reportData.length > 0 ? (
          <EquifaxApplicationReportHistory application={application} reports={reportData} />
        ) : (
          <Stack padding={3} alignItems={'center'} justifyContent={'center'}>
            <Typography>No previous reports available.</Typography>
          </Stack>
        )}
      </Stack>
    </BaseDrawer>
  );
};
