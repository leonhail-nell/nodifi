import { IncomeTableDetails, Motion, StyledTableRow, TableRowCollapse } from '@/components';
import {
  NodifiEnumKindsIncome,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumValuesIncomeSituation,
} from '@/types/enums';
import { ExpandMoreOutlined } from '@mui/icons-material';
import { IconButton, Stack, TableCell, Typography } from '@mui/material';
import { memo, useState } from 'react';

// TODO: Remove type when we have backend types
export type IncomeTableRowData = {
  id: number;
  incomeType: string;
  jobTitle: string;
  jobHours: string;
  companyName: string;
  comments: string;
  address: string;
  situation: Extract<TypeOfNodifiEnumValuesIncomeSituation, 'Current' | 'Previous'>;
  kind: string;
  startDate: string;
  endDate: string;
  time: string;
  netMonthly: string;
};

const IncomeTypeContent = memo(({ data }: { data: IncomeTableRowData }) => {
  switch (data.kind) {
    case NodifiEnumKindsIncome.PAYGEmployment:
      return (
        <Stack>
          <Typography>{data.incomeType}</Typography>
          <Typography>{data.jobHours}</Typography>
        </Stack>
      );
    case NodifiEnumKindsIncome.SelfEmployed:
      return (
        <Stack>
          <Typography>{data.incomeType}</Typography>
          <Typography>{data.companyName}</Typography>
        </Stack>
      );
    default:
      return <Typography>{data.incomeType}</Typography>;
  }
});

const MetaContent = memo(({ data }: { data: IncomeTableRowData }) => {
  switch (data.kind) {
    case NodifiEnumKindsIncome.DisabilitySupportPension:
    case NodifiEnumKindsIncome.OtherBenefits:
    case NodifiEnumKindsIncome.NoIncome:
    case NodifiEnumKindsIncome.IncomeProtectionPayment:
    case NodifiEnumKindsIncome.OtherIncome:
    case NodifiEnumKindsIncome.PAYGEmployment:
      return (
        <Stack>
          <Typography>{data.jobTitle}</Typography>
          <Typography>{data.companyName}</Typography>
        </Stack>
      );
    case NodifiEnumKindsIncome.WorkersCompensation:
      return <Typography>{data.comments}</Typography>;
    case NodifiEnumKindsIncome.RentalIncome:
      return <Typography>{data.address}</Typography>;
    case NodifiEnumKindsIncome.CompanyDirector:
      return <Typography>{data.companyName}</Typography>;
    default:
      return undefined;
  }
});

export const IncomeTableRow = ({ row }: { row: IncomeTableRowData }) => {
  const [open, setOpen] = useState(false);

  return (
    <>
      <StyledTableRow>
        <TableCell>
          <IncomeTypeContent data={row} />
        </TableCell>

        <TableCell>
          <MetaContent data={row} />
        </TableCell>

        <TableCell>{row.startDate}</TableCell>

        <TableCell>{row.situation === NodifiEnumValuesIncomeSituation.Previous ? row.endDate : undefined}</TableCell>

        <TableCell>{row.time}</TableCell>

        <TableCell align={'right'}>
          {row.situation === NodifiEnumValuesIncomeSituation.Previous ? row.netMonthly : undefined}
        </TableCell>

        <TableCell size={'small'}>
          <IconButton size={'small'} onClick={() => setOpen(!open)}>
            <Motion key={row.id} type="rotate" animate={open}>
              <ExpandMoreOutlined fontSize={'small'} />
            </Motion>
          </IconButton>
        </TableCell>
      </StyledTableRow>

      <TableRowCollapse
        open={open}
        tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
        tableCellProps={{ colSpan: 7 }}
      >
        <IncomeTableDetails kind={row.kind} situation={row.situation} />
      </TableRowCollapse>
    </>
  );
};
