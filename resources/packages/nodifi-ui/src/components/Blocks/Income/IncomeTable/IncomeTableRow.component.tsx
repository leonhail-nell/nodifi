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
  situation: TypeOfNodifiEnumValuesIncomeSituation;
  kind: string;
  startDate: string;
  endDate: string;
  time: string;
  netMonthly: string;
};

const IncomeTypeContent = memo(({ data }: { data: App.ApplicationForms.Incomes.Data.Responses.IncomeData }) => {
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
          <Typography>{data.businessName}</Typography>
        </Stack>
      );
    default:
      return <Typography>{data.kind?.name}</Typography>;
  }
});

const MetaContent = memo(({ data }: { data: App.ApplicationForms.Incomes.Data.Responses.IncomeData }) => {
  switch (data.kind?.id) {
    case NodifiEnumKindsIncome.DisabilitySupportPension:
    case NodifiEnumKindsIncome.OtherBenefits:
    case NodifiEnumKindsIncome.NoIncome:
    case NodifiEnumKindsIncome.IncomeProtectionPayment:
    case NodifiEnumKindsIncome.OtherIncome:
      return (
        <Stack>
          <Typography>{data.jobTitle}</Typography>
          <Typography>{data.businessName}</Typography>
        </Stack>
      );
    case NodifiEnumKindsIncome.PAYGEmployment:
      return (
        <Stack>
          <Typography>{data.jobTitle}</Typography>
          <Typography>{data.employerName}</Typography>
        </Stack>
      );
    case NodifiEnumKindsIncome.WorkersCompensation:
      return <Typography>{data.additionalComments}</Typography>;
    case NodifiEnumKindsIncome.RentalIncome:
      return <Typography>{data.address?.fullAddress}</Typography>;
    case NodifiEnumKindsIncome.CompanyDirector:
      return <Typography>{'DIRECTOR - UNSET'}</Typography>;
    default:
      return undefined;
  }
});

export const IncomeTableRow = ({
  onClick,
  row,
}: {
  onClick?: (id: string) => void;
  showEndDate?: boolean;
  situation?: TypeOfNodifiEnumValuesIncomeSituation;
  row: App.ApplicationForms.Incomes.Data.Responses.IncomeData;
}) => {
  const [open, setOpen] = useState(false);

  return (
    <>
      <StyledTableRow onClick={() => onClick?.(row.id)}>
        <TableCell>
          <IncomeTypeContent data={row} />
        </TableCell>

        <TableCell>
          <MetaContent data={row} />
        </TableCell>

        <TableCell>{row.startDate}</TableCell>

        {row.situation === NodifiEnumValuesIncomeSituation.Previous && <TableCell>{row.endDate}</TableCell>}

        <TableCell>{row.duration}</TableCell>

        {row.situation === NodifiEnumValuesIncomeSituation.Current && (
          <TableCell align={'right'}>{row.monthlyAmount?.currency}</TableCell>
        )}

        <TableCell size={'small'}>
          <IconButton
            size={'small'}
            onClick={(e) => {
              e.stopPropagation();
              setOpen(!open);
            }}
          >
            <Motion key={row.id} type="rotate" animate={open}>
              <ExpandMoreOutlined fontSize={'small'} />
            </Motion>
          </IconButton>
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
