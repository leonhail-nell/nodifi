import { Checkbox, FormControlLabel, FormHelperText, RadioGroup, Stack, Typography } from '@mui/material';
import { EnumsApplicationsRoleType } from '@nodifi/types';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useApplicationOwnerAccess } from '../../../hooks';
import { CreateApplicationSchemaSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { RadioCheckField } from '../../Forms/RadioCheckField.component';
import { ApplicationOwner } from './ApplicationOwner.component';

export const CreateApplication = () => {
  const {
    watch,
    setValue,
    formState: { errors },
  } = useFormContext<CreateApplicationSchemaSchemaType>();

  const applicationOwnerAccess = useApplicationOwnerAccess();

  const loanType = watch('loanType');

  const isBusiness = useMemo(() => loanType === EnumsApplicationsRoleType.Business, [loanType]);

  return (
    <Stack spacing={3}>
      <ApplicationOwner access={applicationOwnerAccess} />
      <Stack spacing={2}>
        <Typography variant={'h3'}>Loan Type</Typography>
        <RadioGroup onChange={(_, value) => setValue('loanType', value, { shouldValidate: true })}>
          <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <RadioCheckField
              value={EnumsApplicationsRoleType.Business}
              label={EnumsApplicationsRoleType.Business}
              checked={loanType === EnumsApplicationsRoleType.Business}
            />
            <RadioCheckField
              value={EnumsApplicationsRoleType.Person}
              label={EnumsApplicationsRoleType.Person}
              checked={loanType === EnumsApplicationsRoleType.Person}
            />
          </LayoutGrid>
          {errors.loanType ? <FormHelperText error>{errors.loanType?.message}</FormHelperText> : null}
        </RadioGroup>
        {isBusiness ? (
          <Stack>
            <FormControlLabel
              control={
                <Checkbox onChange={(_, value) => setValue('confirmBusiness', value, { shouldValidate: true })} />
              }
              label="I confirm the asset being purchased is for more than 50% business use."
            />
            {errors.confirmBusiness && <FormHelperText error>{errors.confirmBusiness?.message}</FormHelperText>}
          </Stack>
        ) : null}
      </Stack>
    </Stack>
  );
};
