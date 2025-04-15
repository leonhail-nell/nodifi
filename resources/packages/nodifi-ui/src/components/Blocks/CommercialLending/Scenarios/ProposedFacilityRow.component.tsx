import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import { Box, IconButton, TableCell, TableRow, Typography } from '@mui/material';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Motion } from '../../../common/Motion';
import { TableRowCollapse } from '../../../Tables/TableRowCollapse.component';

interface ProposedFacilityRowProps {
  facility: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioFacilityRowData;
}

export const ProposedFacilityRow = ({ facility }: ProposedFacilityRowProps) => {
  const [expanded, setExpanded] = useState(false);
  const navigate = useNavigate();

  return (
    <>
      <TableRow onClick={() => navigate(`./facilities/${facility.id}`)}>
        <TableCell>{facility.key}</TableCell>
        <TableCell>{facility.product}</TableCell>
        <TableCell>{facility.lender}</TableCell>
        <TableCell align="right">{facility.amountFinanced.currency}</TableCell>
        <TableCell align="right">{facility.rate}%</TableCell>
        <TableCell>{facility.term} Months</TableCell>
        <TableCell>{facility.repaymentType}</TableCell>
        <TableCell align="right">{facility.monthlyRepayment.currency}</TableCell>
        <TableCell align="right">{facility.bufferedRepayment.currency}</TableCell>

        <TableCell size={'small'} padding="none">
          <IconButton
            data-testid="show-securities"
            size={'small'}
            onClick={(e) => {
              e.stopPropagation();
              setExpanded(!expanded);
            }}
          >
            <Motion type="rotate" animate={expanded}>
              <ExpandMoreOutlined fontSize={'small'} />
            </Motion>
          </IconButton>
        </TableCell>
      </TableRow>

      <TableRowCollapse
        open={expanded}
        tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
        tableCellProps={{ colSpan: 11, padding: 'none' }}
      >
        <Box sx={{ padding: 2 }}>
          <Typography variant="body2">Secured By:</Typography>
          {facility.securedBy.length === 0 && <Typography>No attached securities.</Typography>}
          {facility.securedBy.map((security) => (
            <Typography key={security.id}>{security.descriptionWithKey}</Typography>
          ))}
        </Box>
      </TableRowCollapse>
    </>
  );
};
