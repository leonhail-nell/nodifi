import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import { IconButton, Stack, TableCell, Typography } from '@mui/material';
import {
  NodifiEnumKindsIncome,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumValuesIncomeSituation,
} from '@nodifi/types';
import { format } from 'date-fns';
import { MouseEvent, memo, useCallback, useState } from 'react';
import { DateFormat } from '../../../constants';
import { Motion } from '../../common/Motion';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { TableRowCollapse } from '../../Tables/TableRowCollapse.component';
import { IncomeTableDetails } from './IncomeTableDetails.component';

const IncomeTypeContent = memo(({ data }: { data: App.ApplicationForms.Incomes.Data.Responses.IncomeData }) => {
  if (data.isMissingIncomePeriod) {
    return (
      <Typography noWrap variant={'body2'}>
        Missing Employment History
      </Typography>
    );
  }

  switch (data.kind?.id) {
    case NodifiEnumKindsIncome.PAYGEmployment:
      return (
        <Stack>
          <Typography>{data.kind.name}</Typography>
          <Typography>{data.employmentStatus}</Typography>
        </Stack>
      );
    case NodifiEnumKindsIncome.SelfEmployed:
      return (
        <Stack>
          <Typography>{data.kind.name}</Typography>
          <Typography noWrap>{data.businessName}</Typography>
        </Stack>
      );
    default:
      return <Typography>{data.kind?.name}</Typography>;
  }
});

const MetaContent = memo(({ data }: { data: App.ApplicationForms.Incomes.Data.Responses.IncomeData }) => {
  switch (data.kind?.id) {
    case NodifiEnumKindsIncome.PAYGEmployment:
      return (
        <Stack>
          <Typography>{data.jobTitle}</Typography>
          <Typography noWrap>{data.employerName}</Typography>
        </Stack>
      );
    case NodifiEnumKindsIncome.NoIncome:
    case NodifiEnumKindsIncome.OtherIncome:
    case NodifiEnumKindsIncome.OtherBenefits:
    case NodifiEnumKindsIncome.WorkersCompensation:
    case NodifiEnumKindsIncome.IncomeProtectionPayment:
    case NodifiEnumKindsIncome.DisabilitySupportPension:
      return <Typography noWrap>{data.additionalComments}</Typography>;
    case NodifiEnumKindsIncome.RentalIncome:
      return <Typography noWrap>{data.address?.fullAddress}</Typography>;
    case NodifiEnumKindsIncome.CompanyDirector:
      return <Typography noWrap>{data.businessName}</Typography>;
    default:
      return undefined;
  }
});

export const IncomeTableRow = ({
  noBorderBottom,
  onClick,
  row,
}: {
  noBorderBottom?: boolean;
  onClick?: (row: App.ApplicationForms.Incomes.Data.Responses.IncomeData) => void;
  showEndDate?: boolean;
  situation?: TypeOfNodifiEnumValuesIncomeSituation;
  row: App.ApplicationForms.Incomes.Data.Responses.IncomeData;
}) => {
  const [open, setOpen] = useState(false);
  const handleRowClick = useCallback(
    (e: MouseEvent<HTMLTableRowElement>) => {
      if (!onClick) {
        e.stopPropagation();
        setOpen(!open);
        return;
      }

      onClick?.(row);
    },
    [onClick, open, row]
  );

  return (
    <>
      <StyledTableRow
        onClick={handleRowClick}
        noBorderBottom={noBorderBottom}
        sx={(theme) => ({
          backgroundColor: row.isMissingIncomePeriod ? theme.palette.lightBlue[50] : 'transparent',
          '&:hover': {
            backgroundColor: row.isMissingIncomePeriod ? theme.palette.info.lighter : theme.palette.grey[100],
          },
        })}
      >
        <TableCell sx={{ maxWidth: 200 }}>
          <IncomeTypeContent data={row} />
        </TableCell>

        <TableCell sx={{ maxWidth: 300 }}>
          <MetaContent data={row} />
        </TableCell>

        <TableCell>{row.startDate && format(row.startDate, DateFormat.DAY_MONTH_YEAR)}</TableCell>

        {row.situation === NodifiEnumValuesIncomeSituation.Previous && (
          <TableCell>{row.endDate && format(row.endDate, DateFormat.DAY_MONTH_YEAR)}</TableCell>
        )}

        <TableCell>{row.duration}</TableCell>

        {row.situation !== NodifiEnumValuesIncomeSituation.Previous && (
          <TableCell align={'right'}>{row.monthlyAmount?.currency}</TableCell>
        )}

        <TableCell size={'small'} data-testid={'expand-row'} height={55}>
          {!row.isMissingIncomePeriod && (
            <IconButton
              size="small"
              onClick={(e) => {
                e.stopPropagation();
                setOpen(!open);
              }}
            >
              <Motion key={row.id} type="rotate" animate={open}>
                <ExpandMoreOutlined fontSize={'small'} />
              </Motion>
            </IconButton>
          )}
        </TableCell>
      </StyledTableRow>

      {row.kind?.id && (
        <TableRowCollapse
          open={open}
          tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
          tableCellProps={{ colSpan: 7 }}
        >
          <IncomeTableDetails kind={row.kind.id} situation={row.situation} row={row} />
        </TableRowCollapse>
      )}
    </>
  );
};
