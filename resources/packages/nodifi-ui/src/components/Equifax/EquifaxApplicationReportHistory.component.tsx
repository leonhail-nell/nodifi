import { zodResolver } from '@hookform/resolvers/zod';
import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { Button, Divider, Link, Stack } from '@mui/material';
import {
  EquifaxEnumsCollateralClass,
  EquifaxEnumsReportType,
  EquifaxEnumsSearchMethod,
  EquifaxEnumsSerialNumberType,
} from '@nodifi/types';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { DateFormat } from '../../constants';
import {
  useCreateApplicationPpsrReport,
  useGetApplicationApplyReport,
  useGetApplicationBusinessReport,
  useGetApplicationPpsrReport,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { EquifaxPPSRSearchSchema, EquifaxPPSRSearchSchemaType } from '../../schemas';
import { NavigationBack } from '../common/Navigation/NavigationBack.component';
import { EquifaxApplicationApplyReport } from './EquifaxApplicationApplyReport.component';
import { EquifaxApplicationBusinessReport } from './EquifaxApplicationBusinessReport.component';
import { EquifaxApplicationPPSRReport } from './EquifaxApplicationPPSRReport.component';
import { EquifaxReportListItem } from './EquifaxReportListItem.component';

interface EquifaxApplicationReportHistoryProps {
  application?: string;
  reports: App.Equifax.Data.EquifaxReportRowData[];
}

export const EquifaxApplicationReportHistory = ({ application, reports }: EquifaxApplicationReportHistoryProps) => {
  const { addNotification } = useNotifications();
  const [editReport, setEditReport] = useState<boolean>(false);
  const [selectedReport, setSelectedReport] = useState<Partial<App.Equifax.Data.EquifaxReportRowData>>();

  const { data: ppsrData } = useGetApplicationPpsrReport(
    application,
    selectedReport?.id,
    selectedReport?.reportType === EquifaxEnumsReportType.PpsrSearch
  );

  const { data: applyData } = useGetApplicationApplyReport(
    application,
    selectedReport?.id,
    selectedReport?.reportType === EquifaxEnumsReportType.Apply ||
      selectedReport?.reportType === EquifaxEnumsReportType.CommercialApply
  );

  const { data: businessData } = useGetApplicationBusinessReport(
    application,
    selectedReport?.id,
    selectedReport?.reportType === EquifaxEnumsReportType.CompanyBeneficialOwnership ||
      selectedReport?.reportType === EquifaxEnumsReportType.CompanyFileCurrent
  );

  const handleReportClick = useCallback(
    (report: App.Equifax.Data.EquifaxReportRowData) => {
      setSelectedReport({
        id: report.id,
        reportType: report.reportType,
        name: report.name,
        status: report.status,
        downloadLink: report.downloadLink,
      });
    },
    [setSelectedReport]
  );

  const handleShowFormEdit = useCallback(() => {
    setEditReport(true);
  }, [setEditReport]);

  const handleReportClose = useCallback(() => {
    setSelectedReport(undefined);
    setEditReport(false);
  }, [setSelectedReport]);

  const values = useMemo(() => {
    return {
      searchMethod: ppsrData?.searchMethod ?? EquifaxEnumsSearchMethod.SerialNumber,
      searchTerm: ppsrData?.searchTerm ?? '',
      collateralClass: ppsrData?.collateralClass ?? EquifaxEnumsCollateralClass.MotorVehicle,
      numberType: ppsrData?.numberType ?? EquifaxEnumsSerialNumberType.Vin,
      validateVIN: ppsrData?.validateVin ?? false,
    };
  }, [ppsrData]);

  const methods = useForm<EquifaxPPSRSearchSchemaType>({
    resolver: zodResolver(EquifaxPPSRSearchSchema),
    defaultValues: {
      searchMethod: EquifaxEnumsSearchMethod.SerialNumber,
      collateralClass: EquifaxEnumsCollateralClass.MotorVehicle,
      numberType: EquifaxEnumsSerialNumberType.Vin,
      validateVIN: false,
    },
    mode: 'onBlur',
    values: values,
  });

  const { mutate: createApplicationPpsrReport } = useCreateApplicationPpsrReport();

  const handlePpsrRunReport = useCallback(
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
            setSelectedReport({
              id: response.id,
              reportType: EquifaxEnumsReportType.PpsrSearch,
              status: response.status,
            });
            setEditReport(false);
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

  const filename = useMemo(() => {
    return `Equifax-${selectedReport?.reportType}-${selectedReport?.name}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`;
  }, [selectedReport]);

  return (
    <>
      {!selectedReport?.id ? (
        <Stack divider={<Divider />}>
          {reports.map((report) => (
            <EquifaxReportListItem key={report.id} report={report} onClick={handleReportClick} />
          ))}
        </Stack>
      ) : (
        <Stack sx={{ containerType: 'inline-size' }} flexGrow={1} padding={3} spacing={2}>
          <Stack flexDirection={'row'} alignItems={'center'} justifyContent={'space-between'}>
            <NavigationBack label={'Reports'} onClick={handleReportClose} />
            {selectedReport?.reportType !== EquifaxEnumsReportType.PpsrSearch && selectedReport?.downloadLink && (
              <Link href={selectedReport?.downloadLink} target="_blank" download={filename}>
                <Button variant={'contained'} color={'primary'} startIcon={<DownloadOutlined />}>
                  Download PDF
                </Button>
              </Link>
            )}
          </Stack>
          <FormProvider {...methods}>
            {selectedReport?.reportType === EquifaxEnumsReportType.PpsrSearch && (
              <EquifaxApplicationPPSRReport
                ppsrReport={editReport ? undefined : ppsrData}
                handleReportRun={handlePpsrRunReport}
                handleResetReportState={handleShowFormEdit}
              />
            )}
            {(selectedReport?.reportType === EquifaxEnumsReportType.Apply ||
              selectedReport?.reportType === EquifaxEnumsReportType.CommercialApply) &&
              applyData && <EquifaxApplicationApplyReport applyReport={applyData} />}

            {(selectedReport?.reportType === EquifaxEnumsReportType.CompanyBeneficialOwnership ||
              selectedReport?.reportType === EquifaxEnumsReportType.CompanyFileCurrent) &&
              businessData && <EquifaxApplicationBusinessReport businessReport={businessData} />}
          </FormProvider>
        </Stack>
      )}
    </>
  );
};
