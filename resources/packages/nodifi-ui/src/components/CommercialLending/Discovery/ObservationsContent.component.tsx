import { Box, Stack, Typography } from '@mui/material';
import { Control, Controller } from 'react-hook-form';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

export const ObservationsContent = ({ control }: { control: Control<EditFinancialAnalysisSchemaType> }) => {
  return (
    <Stack spacing={2}>
      <Stack spacing={2}>
        <Typography>
          Record your key observations about the client's business. What have you observed around:
        </Typography>

        <Box component="ul">
          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Profitability margins, growth, trends etc</Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">
              Cash flow driver changes and underlying cash flow performance of the business
            </Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Level of equity and debt utilised to run the business operation</Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">
              Include modelling around the changes to the 7 cash flow drivers and impact to Net Cash Flow and Operating
              Profit
            </Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Other</Typography>
          </Stack>
        </Box>
      </Stack>

      <Controller
        control={control}
        name={'observations'}
        render={({ field }) => (
          <TextEditorField
            {...field}
            editable={true}
            sx={(theme) => ({
              minHeight: theme.spacing(50),
            })}
          />
        )}
      />
    </Stack>
  );
};
