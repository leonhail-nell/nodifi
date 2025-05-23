import FileOpenOutlined from '@mui/icons-material/FileOpenOutlined';
import Sync from '@mui/icons-material/Sync';
import { Chip, IconButton, Link, Stack, Typography } from '@mui/material';
import { EquifaxEnumsReportType, EquifaxEnumsStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { DateFormat } from '../../constants';
import { Motion } from '../common/Motion';

type EquifaxReportListItemProps = {
  report: App.Equifax.Data.EquifaxReportRowData;
  onClick?: (product: App.Equifax.Data.EquifaxReportRowData) => void;
};

export const EquifaxReportListItem = ({ report, onClick }: EquifaxReportListItemProps) => {
  const isPending = useMemo(
    () => report.status === EquifaxEnumsStatus.Running || report.status === EquifaxEnumsStatus.Pending,
    [report.status]
  );

  const chipVariant = useMemo(() => {
    if (isPending) return 'info';
    if (report.status === EquifaxEnumsStatus.Failed) return 'error';
    return 'success';
  }, [isPending, report.status]);

  const fileName = useMemo(() => {
    const { name, reportType, createdAt } = report;
    const date = format(createdAt, DateFormat.DAY_MONTH_YEAR_TIME);

    switch (reportType) {
      case EquifaxEnumsReportType.CompanyFileCurrent:
        return `Equifax-CompanyFile-${name}-${date}.pdf`;
      case EquifaxEnumsReportType.CompanyBeneficialOwnership:
        return `Equifax-BeneficialOwner-${name}-${date}.pdf`;
      case EquifaxEnumsReportType.PpsrSearch:
        return `Equifax-PPSR-${name}-${date}.pdf`;
      default:
        return `Equifax-${reportType.replaceAll(' ', '')}-${name}-${date}.pdf`;
    }
  }, [report]);

  return (
    <Stack
      paddingBlock={1}
      paddingInline={3}
      spacing={2}
      flexDirection={'row'}
      alignItems={'center'}
      justifyContent={'space-between'}
      onClick={() => onClick?.(report)}
      sx={{
        cursor: 'pointer',
        '&:hover': {
          backgroundColor: (theme) => theme.palette.grey[100],
        },
      }}
    >
      <Stack flex={2} alignItems={'flex-start'}>
        <Typography variant={'body2'}>{report.reportType}</Typography>
        {report.name && (
          <Typography variant={'small'} fontWeight={600}>
            {report.name}
          </Typography>
        )}
        <Typography variant={'small'}>{report.description}</Typography>
      </Stack>
      <Stack flex={1} alignItems={'flex-start'}>
        <Chip
          icon={
            isPending ? (
              <Motion type={'spin'} animate={true}>
                <Sync color={'info'} sx={{ display: 'block' }} />
              </Motion>
            ) : undefined
          }
          size={'small'}
          variant={chipVariant}
          label={report.status}
        />
      </Stack>
      <Stack flex={1} alignItems={'center'}>
        <Typography variant={'small'}>{format(new Date(report.createdAt), DateFormat.DAY_MONTH_YEAR_TIME)}</Typography>
      </Stack>
      <Stack flex={1} alignItems={'center'} maxWidth={10}>
        {report.downloadLink && (
          <Link href={report.downloadLink} target="_blank" download={fileName} onClick={(e) => e.stopPropagation()}>
            <IconButton color={'primary'} size={'small'}>
              <FileOpenOutlined />
            </IconButton>
          </Link>
        )}
      </Stack>
    </Stack>
  );
};
