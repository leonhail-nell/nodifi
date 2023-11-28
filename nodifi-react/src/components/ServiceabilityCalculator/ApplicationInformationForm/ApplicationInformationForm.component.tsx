import { FieldWrapper, MaskedTextField } from '@/components';
import { ServiceabilityCalculatorFormWrapperSchemaType } from '@/features/serviceabilityCalculator/ServiceabilityCalculator/ServiceabilityCalculator.schema';
import {
  EnumsAuState,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
} from '@/types/enums';
import Info from '@mui/icons-material/Info';
import { Autocomplete, Box, TextField, ToggleButton, ToggleButtonGroup, Tooltip, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export const ApplicationInformationForm = () => {
  const {
    formState: { errors },
    control,
    register,
  } = useFormContext<ServiceabilityCalculatorFormWrapperSchemaType>();

  return (
    <>
      <Box marginBottom={2}>
        <Typography variant="h4" component="h4">
          Application Information
        </Typography>
      </Box>

      <Box display={'flex'} gap={2} sx={{ flexWrap: { xs: 'wrap', md: 'nowrap' } }}>
        <FieldWrapper
          fieldId="applicants"
          error={!!errors.applicants}
          errorMessage={errors.applicants?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Number of Applicants
                </Typography>
                <Tooltip placement="top" title="How many applicants will be on the new loan.">
                  <Info color="info" />
                </Tooltip>
              </Box>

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
                    <ToggleButton sx={{ flexGrow: 1, paddingBlock: 2 }} value={'1'} id="singleApplicant">
                      1
                    </ToggleButton>
                    <ToggleButton sx={{ flexGrow: 1, paddingBlock: 2 }} value={'2'} id="multipleApplicant">
                      2
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            </>
          )}
        ></FieldWrapper>

        <FieldWrapper
          fieldId="relationshipStatus"
          error={!!errors.relationshipStatus}
          errorMessage={errors.relationshipStatus?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Relationship Status
                </Typography>
                <Tooltip placement="top" title="The relationship status of the applicant(s).">
                  <Info color="info" />
                </Tooltip>
              </Box>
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
                    <ToggleButton
                      sx={{ flexGrow: 1, paddingBlock: 2 }}
                      value={NodifiServiceabilityEnumRelationshipStatus.Partnered}
                    >
                      {NodifiServiceabilityEnumRelationshipStatus.Partnered}
                    </ToggleButton>
                    <ToggleButton
                      sx={{ flexGrow: 1, paddingBlock: 2 }}
                      value={NodifiServiceabilityEnumRelationshipStatus.Single}
                    >
                      {NodifiServiceabilityEnumRelationshipStatus.Single}
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            </>
          )}
        ></FieldWrapper>
      </Box>
      <Box display={'flex'} gap={2} sx={{ flexWrap: { xs: 'wrap', md: 'nowrap' } }}>
        <FieldWrapper
          fieldId="dependantCount"
          error={!!errors.dependantCount}
          errorMessage={errors.dependantCount?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Number of Dependants
                </Typography>
                <Tooltip
                  title="The number of individuals such as another family member who relies on the applicant(s) for financial
            support."
                >
                  <Info color="info" />
                </Tooltip>
              </Box>
              <MaskedTextField
                id="dependantCountField"
                fullWidth
                name={'dependantCount'}
                sx={{ flexGrow: 1 }}
                error={!!errors.dependantCount}
                ptRegister={register('dependantCount')}
                maskOptions={{
                  mask: /^[0-5]$/,
                }}
                InputProps={{
                  inputProps: { style: { textAlign: 'right' } },
                }}
              />
            </>
          )}
        ></FieldWrapper>

        <FieldWrapper
          fieldId="residentialStatus"
          error={!!errors.residentialStatus}
          errorMessage={errors.residentialStatus?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Residential Status
                </Typography>
                <Tooltip placement="top" title="The current living situation for the applicant(s).">
                  <Info color="info" />
                </Tooltip>
              </Box>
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
            </>
          )}
        ></FieldWrapper>
      </Box>

      <Box display={'flex'} gap={2}>
        <Box width={{ xs: '100%', md: '50%' }} paddingRight={{ xs: 0, md: 1 }}>
          <FieldWrapper
            fieldId="state"
            error={!!errors.state}
            errorMessage={errors.state?.message}
            renderField={() => (
              <>
                <Box alignItems={'center'} display={'flex'} flexWrap={'nowrap'} marginBottom={1}>
                  <Typography variant="body1" component="span">
                    State
                  </Typography>
                </Box>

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
              </>
            )}
          ></FieldWrapper>
        </Box>
      </Box>
    </>
  );
};
