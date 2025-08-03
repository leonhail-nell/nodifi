import { Box, Stack, Typography } from '@mui/material';
import { Control, Controller } from 'react-hook-form';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

export const IndustryAnalysisContent = ({ control }: { control: Control<EditFinancialAnalysisSchemaType> }) => {
  return (
    <Stack spacing={2}>
      <Stack spacing={2}>
        <Typography>The key insights of the customers' primary industry(ies) including:</Typography>

        <Box component="ul">
          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Industry Definition</Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Industry Overview</Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Current Performance</Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Revenue Growth</Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Sector v Industry Costs</Typography>
          </Stack>

          <Stack spacing={1} direction={'row'}>
            <span>&bull;</span>
            <Typography component="li">Competitor Analysis</Typography>
          </Stack>
        </Box>
      </Stack>

      <Controller
        control={control}
        name={'industryAnalysis'}
        render={({ field }) => (
          <TextEditorField
            {...field}
            editable={true}
            sx={(theme) => ({
              minHeight: theme.spacing(25),
            })}
          />
        )}
      />
    </Stack>
  );
};
