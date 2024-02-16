import { FieldWrapper, IncrementorField, LayoutGrid } from '@/components';
import { ServiceabilityCalculatorSchemaType } from '@/features';
import {
  EnumsAuState,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
} from '@/types/enums';
import { InfoOutlined } from '@mui/icons-material';
import { Autocomplete, Stack, TextField, ToggleButton, ToggleButtonGroup, Tooltip, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export const ApplicationInformationForm = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<ServiceabilityCalculatorSchemaType>();

  return (
    <Stack direction="column" mb={2}>
      <Typography variant="h4">Application Information</Typography>
      <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId="applicants"
          error={!!errors.applicants}
          errorMessage={errors.applicants?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} alignItems="center" justifyContent="space-between">
                <Typography variant="body1">Number of Applicants</Typography>
                <Tooltip placement="top" title="How many applicants will be on the new loan.">
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <Controller
                control={control}
                name="applicants"
                render={({ field: { onChange, value, ...field } }) => (
                  <ToggleButtonGroup
                    value={value ?? null}
                    onChange={(_, data) => {
                      onChange(data ?? value);
                    }}
                    exclusive
                    fullWidth
                    {...field}
                  >
                    <ToggleButton value={'1'} id="singleApplicant">
                      1
                    </ToggleButton>
                    <ToggleButton value={'2'} id="multipleApplicant">
                      2
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            </Stack>
          )}
        ></FieldWrapper>
        <FieldWrapper
          fieldId="relationshipStatus"
          error={!!errors.relationshipStatus}
          errorMessage={errors.relationshipStatus?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} alignItems="center" justifyContent="space-between">
                <Typography variant="body1">Relationship Status</Typography>
                <Tooltip placement="top" title="The relationship status of the applicant(s).">
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <Controller
                control={control}
                name="relationshipStatus"
                render={({ field: { value, onChange, ...field } }) => (
                  <ToggleButtonGroup
                    id="relationshipStatusField"
                    value={value ?? null}
                    onChange={(_, data) => {
                      onChange(data ?? value);
                    }}
                    exclusive
                    fullWidth
                    {...field}
                  >
                    <ToggleButton value={NodifiServiceabilityEnumRelationshipStatus.Partnered}>
                      {NodifiServiceabilityEnumRelationshipStatus.Partnered}
                    </ToggleButton>
                    <ToggleButton value={NodifiServiceabilityEnumRelationshipStatus.Single}>
                      {NodifiServiceabilityEnumRelationshipStatus.Single}
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            </Stack>
          )}
        ></FieldWrapper>
        <FieldWrapper
          fieldId="dependantCount"
          error={!!errors.dependantCount}
          errorMessage={errors.dependantCount?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} alignItems="center" justifyContent="space-between">
                <Typography variant="body1">Number of Dependants</Typography>
                <Tooltip
                  placement="top"
                  title="The number of individuals such as another family member who relies on the applicant(s) for financial
            support."
                >
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <IncrementorField control={control} maxValue={5} minValue={0} placeholder="0" name={'dependantCount'} />
            </Stack>
          )}
        ></FieldWrapper>
        <FieldWrapper
          fieldId="residentialStatus"
          error={!!errors.residentialStatus}
          errorMessage={errors.residentialStatus?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} alignItems="center" justifyContent="space-between">
                <Typography variant="body1">Residential Status</Typography>
                <Tooltip placement="top" title="The current living situation for the applicant(s).">
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <Controller
                control={control}
                name="residentialStatus"
                render={({ field: { value, ref, onChange, ...field } }) => (
                  <Autocomplete
                    id="residentialStatusField"
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    {...field}
                    autoSelect
                    disableClearable
                    value={value ?? null}
                    isOptionEqualToValue={(option, value) => option === value}
                    options={Object.values(NodifiServiceabilityEnumResidentialStatus)}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                  />
                )}
              />
            </Stack>
          )}
        ></FieldWrapper>
        <FieldWrapper
          fieldId="state"
          error={!!errors.state}
          errorMessage={errors.state?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Typography variant="body1">State</Typography>
              <Controller
                control={control}
                name="state"
                render={({ field: { value, ref, onChange, ...field } }) => (
                  <Autocomplete
                    id="stateField"
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    autoSelect
                    disableClearable
                    value={value ?? null}
                    isOptionEqualToValue={(option, value) => option === value}
                    options={Object.values(EnumsAuState)}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                  />
                )}
              />
            </Stack>
          )}
        ></FieldWrapper>
      </LayoutGrid>
    </Stack>
  );
};
