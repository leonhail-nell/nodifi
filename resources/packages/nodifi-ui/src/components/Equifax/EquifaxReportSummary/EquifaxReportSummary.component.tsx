import { FieldWrapper, KeyValue, LayoutGrid, PageLoader } from '@/components';
import { DateFormat } from '@/constants';
import { useEquifaxDownloadReportsCsv, useEquifaxSummary } from '@/hooks';
import { useNotifications } from '@/providers';
import { getServerError } from '@/utils';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { format, startOfMonth } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';

export const EquifaxReportSummary = () => {
  const { data, isFetching } = useEquifaxSummary();
  const { mutate: downloadCsv } = useEquifaxDownloadReportsCsv();
  const { addNotification } = useNotifications();

  const currentDate = useMemo(() => new Date(), []);

  const [startDate, setStartDate] = useState(format(startOfMonth(currentDate), DateFormat.YEAR_MONTH_DAY));
  const [endDate, setEndDate] = useState(format(currentDate, DateFormat.YEAR_MONTH_DAY));

  const firstDateOfMonth = useMemo(() => format(startOfMonth(currentDate), DateFormat.YEAR_MONTH_DAY), [currentDate]);
  const currentDateOfMonth = useMemo(() => format(currentDate, DateFormat.YEAR_MONTH_DAY), [currentDate]);

  const handleExportCsv = useCallback(async () => {
    downloadCsv(
      { startDate, endDate },
      {
        onError: (data) => addNotification({ title: getServerError(data), severity: 'error' }),
      }
    );
  }, [downloadCsv, addNotification, startDate, endDate]);

  if (isFetching) {
    return <PageLoader isLoading={isFetching} />;
  }

  return (
    <Stack spacing={2}>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 6 }} alignItems={'center'}>
        <Typography variant="h3">Summary</Typography>
        <Stack direction="row" justifyContent={'end'} alignItems="center" spacing={2}>
          <FieldWrapper
            fieldId="startDate"
            label={''}
            disableHelperText
            renderField={() => (
              <DesktopDatePicker
                format={DateFormat.DAY_MONTH_YEAR}
                value={startDate}
                disableFuture
                disableHighlightToday
                maxDate={endDate ?? currentDateOfMonth}
                onChange={(date: string | null) => {
                  setStartDate(date ? format(date, DateFormat.YEAR_MONTH_DAY) : firstDateOfMonth);
                }}
              />
            )}
          />
          <Typography variant="label">to</Typography>
          <FieldWrapper
            fieldId="endDate"
            label={''}
            disableHelperText
            renderField={() => (
              <DesktopDatePicker
                format={DateFormat.DAY_MONTH_YEAR}
                value={endDate}
                disableFuture
                disableHighlightToday
                minDate={startDate ?? firstDateOfMonth}
                onChange={(date: string | null) => {
                  setEndDate(date ? format(date, DateFormat.YEAR_MONTH_DAY) : currentDateOfMonth);
                }}
              />
            )}
          />
          <Divider orientation="vertical" />
          <Button variant="contained" sx={{ whiteSpace: 'nowrap', minWidth: 130 }} onClick={handleExportCsv}>
            Download CSV
          </Button>
        </Stack>
      </LayoutGrid>

      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 4 }} py={2}>
        <KeyValue
          keyText={'Reports Completed'}
          valueText={data?.completed}
          showSkeleton
          valueProps={{
            variant: 'h4',
          }}
        />
        <KeyValue
          keyText={'Reports Failed'}
          valueText={data?.failed || '0'}
          showSkeleton
          valueProps={{
            variant: 'h4',
          }}
        />
        <KeyValue
          keyText={'Cost'}
          valueText={data?.cost.currency}
          showSkeleton
          valueProps={{
            variant: 'h4',
          }}
        />
      </LayoutGrid>

      <Divider />
    </Stack>
  );
};
