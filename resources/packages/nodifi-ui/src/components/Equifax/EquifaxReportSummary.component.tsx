import { Box, Button, Divider, Stack, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { getServerError } from '@nodifi/utils';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { DateFormat, EQUIFAX_END_DATE_OF_MONTH, EQUIFAX_FIRST_DATE_OF_MONTH } from '../../constants';
import { useEquifaxDownloadReportsCsv, useEquifaxSummary } from '../../hooks';
import { useNotifications } from '../../providers';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const EquifaxReportSummary = () => {
  const { mutate: downloadCsv } = useEquifaxDownloadReportsCsv();
  const { addNotification } = useNotifications();
  const [dateFrom, setDateFrom] = useState(EQUIFAX_FIRST_DATE_OF_MONTH);
  const [dateTo, setDateTo] = useState(EQUIFAX_END_DATE_OF_MONTH);
  const { data, isFetching } = useEquifaxSummary({ dateFrom, dateTo });

  const handleExportCsv = useCallback(async () => {
    downloadCsv(
      { dateFrom, dateTo },
      {
        onError: (data) => addNotification({ title: getServerError(data), severity: 'error' }),
      }
    );
  }, [downloadCsv, addNotification, dateFrom, dateTo]);

  return (
    <Stack spacing={2}>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 6 }} alignItems={'center'}>
        <Typography variant="h3">Summary</Typography>
        <Stack direction="row" justifyContent={'end'} alignItems="center" spacing={2}>
          <FieldWrapper
            fieldId="dateFrom"
            label={''}
            disableHelperText
            renderField={() => (
              <DesktopDatePicker
                format={DateFormat.DAY_MONTH_YEAR}
                value={dateFrom}
                disableFuture
                disableHighlightToday
                maxDate={dateTo ?? EQUIFAX_END_DATE_OF_MONTH}
                onChange={(date: string | null) => {
                  setDateFrom(date ? format(date, DateFormat.YEAR_MONTH_DAY) : EQUIFAX_FIRST_DATE_OF_MONTH);
                }}
              />
            )}
          />
          <Typography variant="label">to</Typography>
          <FieldWrapper
            fieldId="dateTo"
            label={''}
            disableHelperText
            renderField={() => (
              <DesktopDatePicker
                format={DateFormat.DAY_MONTH_YEAR}
                value={dateTo}
                disableHighlightToday
                minDate={dateFrom ?? EQUIFAX_FIRST_DATE_OF_MONTH}
                onChange={(date: string | null) => {
                  setDateTo(date ? format(date, DateFormat.YEAR_MONTH_DAY) : EQUIFAX_END_DATE_OF_MONTH);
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

      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 4 }}>
        <Box bgcolor={(theme) => theme.palette.grey[50]} p={3} borderRadius={2}>
          <KeyValue
            keyText={'Reports Completed'}
            valueText={data?.completed || '0'}
            showSkeleton
            isLoading={isFetching}
            valueProps={{
              variant: 'h4',
            }}
          />
        </Box>
        <Box bgcolor={(theme) => theme.palette.grey[50]} p={3} borderRadius={2}>
          <KeyValue
            keyText={'Reports Failed'}
            valueText={data?.failed || '0'}
            showSkeleton
            isLoading={isFetching}
            valueProps={{
              variant: 'h4',
            }}
          />
        </Box>
        <Box bgcolor={(theme) => theme.palette.grey[50]} p={3} borderRadius={2}>
          <KeyValue
            keyText={'Cost'}
            valueText={data?.cost.currency || '$0.00'}
            showSkeleton
            isLoading={isFetching}
            valueProps={{
              variant: 'h4',
            }}
          />
        </Box>
      </LayoutGrid>

      <Divider />
    </Stack>
  );
};
