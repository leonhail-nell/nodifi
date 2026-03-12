import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { EquifaxEnumsFormRequestPermissionType, EquifaxEnumsProduct, EquifaxEnumsReportType } from '@nodifi/types';
import { queryKeys } from '@nodifi/utils';
import { useQueryClient } from '@tanstack/react-query';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useForm } from 'react-hook-form';
import { DateFormat, EquifaxTabs, Modal } from '../../constants';
import {
  useCreateApplicationApplyReport,
  useGetApplicationApplyReport,
  useGetApplicationEquifaxReports,
  useModal,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { EquifaxApplicationApplySchema, EquifaxApplicationApplySchemaType } from '../../schemas';
import { EquifaxThemeProvider } from '../../themes';
import { BaseEquifaxReportDrawer, EquifaxApplyPersonData, EquifaxReportMethodEnum } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { Motion } from '../common/Motion';
import { EquifaxApplicationApplyForm } from './EquifaxApplicationApplyForm.component';
import { EquifaxApplicationApplyReport } from './EquifaxApplicationApplyReport.component';
import { EquifaxApplicationReportHistory } from './EquifaxApplicationReportHistory.component';
import { EquifaxReportCard } from './EquifaxReportCard.component';

interface EquifaxReportPersonDrawerProps extends BaseEquifaxReportDrawer {
  personData: EquifaxApplyPersonData;
  onOpen?: () => void;
}

export const EquifaxPersonReportDrawer = ({
  application,
  availableProducts,
  personData,
  onOpen,
}: EquifaxReportPersonDrawerProps) => {
  const [defaultProduct] = useState<App.Equifax.Data.ProductData | null>(
    (availableProducts.length === 1 && availableProducts.at(0)) || null
  );
  const [tab, setTab] = useState<string>(EquifaxTabs.AvailableReports);
  const [reportId, setReportId] = useState<string>();
  const [productType, setProductType] = useState<App.Equifax.Data.ProductData | null>(defaultProduct);
  const [, close, isOpen] = useModal(Modal.EquifaxPersonReportDrawer);
  const isOpenPrevRef = useRef(isOpen);

  const reportType = useMemo(() => {
    switch (productType?.title) {
      case EquifaxEnumsProduct.EquifaxApply:
        return EquifaxEnumsReportType.Apply;
      case EquifaxEnumsProduct.EquifaxCommercialApply:
        return EquifaxEnumsReportType.CommercialApply;
      default:
        return null;
    }
  }, [productType]);

  const permissionType = useMemo(() => {
    switch (productType?.title) {
      case EquifaxEnumsProduct.EquifaxApply:
        return EquifaxEnumsFormRequestPermissionType.Consumer;
      case EquifaxEnumsProduct.EquifaxCommercialApply:
        return EquifaxEnumsFormRequestPermissionType.Commercial;
      default:
        return null;
    }
  }, [productType]);

  const queryClient = useQueryClient();
  const { data: applyReport } = useGetApplicationApplyReport(application, reportId, reportType !== null);
  const { data: reportData, isSuccess } = useGetApplicationEquifaxReports(application, true, {
    personId: personData.id,
  });
  const { mutate: runApplyReport, isPending: isApplyReportRunning } = useCreateApplicationApplyReport();
  const { addNotification } = useNotifications();

  const methods = useForm<EquifaxApplicationApplySchemaType>({
    resolver: zodResolver(EquifaxApplicationApplySchema),
    defaultValues: {
      reportMethod: EquifaxReportMethodEnum.PersonalDetails,
      fullName: '',
      firstName: '',
      middleName: '',
      lastName: '',
      gender: null,
      driversLicenceNumber: '',
      dateOfBirth: null,
      currentStreetName: '',
      currentStreetType: '',
      currentState: '',
      fileNumber: '',
      scorecardId: [],
      permissionType: null,
      creditFileConsent: false,
      consumerCommercialConsent: false,
    },
    mode: 'onChange',
    values: {
      reportMethod: EquifaxReportMethodEnum.PersonalDetails,
      fullName: personData?.fullName || '',
      firstName: personData?.firstName || '',
      middleName: personData.middleName || '',
      lastName: personData?.lastName || '',
      gender: personData?.gender || null,
      driversLicenceNumber: personData?.driversLicenceNumber || '',
      dateOfBirth: personData?.dateOfBirth,
      currentStreetName: personData?.currentAddress.streetName || '',
      currentStreetType: personData?.currentAddress.streetType || '',
      currentState: personData?.currentAddress.state || '',
      previousStreetName: personData?.previousAddress?.streetName || '',
      previousStreetType: personData?.previousAddress?.streetType || '',
      previousState: personData?.previousAddress?.state || '',
      fileNumber: '',
      scorecardId: [],
      permissionType: permissionType,
      creditFileConsent: false,
      consumerCommercialConsent: false,
    },
  });

  const { trigger, register, control, handleSubmit, reset } = methods;

  const handleProductSelection = useCallback((product: App.Equifax.Data.ProductData) => {
    setProductType(product);
  }, []);

  const handleReportRun = useCallback(() => {
    handleSubmit((data: EquifaxApplicationApplySchemaType) => {
      const { dateOfBirth, ...restData } = data;

      runApplyReport(
        {
          application,
          personId: personData.id,
          dateOfBirth: dateOfBirth ? format(dateOfBirth, DateFormat.YEAR_MONTH_DAY) : '',
          ...restData,
        },
        {
          onSuccess: (response: App.Equifax.Data.Responses.ApplyEquifaxReportData) => {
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
    })();
  }, [addNotification, application, handleSubmit, personData.id, runApplyReport]);

  const handleClose = useCallback(() => {
    setProductType(defaultProduct);
    setReportId(undefined);
    setTab(EquifaxTabs.AvailableReports);
    reset();
    close();
  }, [defaultProduct, close, reset]);

  const previousReportsLabel = useMemo(
    () => (reportData && reportData.length > 0 ? `Previous Reports (${reportData.length})` : 'Previous Reports'),
    [reportData]
  );

  useEffect(() => {
    trigger([
      'firstName',
      'lastName',
      'gender',
      'dateOfBirth',
      'currentStreetName',
      'currentStreetType',
      'currentState',
    ]);
  }, [personData, trigger, productType, isOpen, onOpen]);

  // When the drawer is opened we call the onOpen callback we only want to do this when the drawer transitions from closed to open
  useEffect(() => {
    if (!isOpenPrevRef.current && isOpen) {
      onOpen?.();
    }

    isOpenPrevRef.current = isOpen;
  }, [isOpen, onOpen]);

  useEffect(() => {
    if (isSuccess) {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'insights'] });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.show(application ?? '', personData.id ?? ''),
      });
    }
  }, [queryClient, application, personData.id, isSuccess]);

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

        {tab === EquifaxTabs.AvailableReports ? (
          <EquifaxThemeProvider>
            <Stack
              display={'flex'}
              justifyContent={reportType ? 'flex-start' : 'center'}
              padding={reportType ? 3 : 6}
              spacing={3}
              flexGrow={1}
            >
              {productType && applyReport ? (
                <EquifaxApplicationApplyReport applyReport={applyReport} />
              ) : productType ? (
                <EquifaxApplicationApplyForm
                  control={control}
                  handleProductSelection={handleProductSelection}
                  register={register}
                  personData={personData}
                  productType={productType}
                  onClick={handleReportRun}
                  isReportRunning={isApplyReportRunning}
                  otherProducts={availableProducts.filter((product) => product.title !== productType.title)}
                />
              ) : (
                availableProducts.map((product) => (
                  <Motion key={product.title} animate={true} type={'fade'}>
                    <EquifaxReportCard
                      product={product}
                      onClick={handleProductSelection}
                      sx={{
                        height: '100%',
                        width: '100%',
                      }}
                    />
                  </Motion>
                ))
              )}
            </Stack>
          </EquifaxThemeProvider>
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
