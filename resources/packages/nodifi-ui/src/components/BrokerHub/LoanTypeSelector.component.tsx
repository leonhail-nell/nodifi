import {
  Box,
  Button,
  FormControl,
  InputLabel,
  Menu,
  MenuItem,
  Select,
  SelectChangeEvent,
  Stack,
  Typography,
} from '@mui/material';
import {
  NodifiBrokerBibleEnumsApplicationType,
  TypeOfNodifiBrokerBibleEnumsApplicationType,
  TypeOfNodifiBrokerBibleEnumsCategory,
  TypeOfNodifiBrokerBibleEnumsIndustry,
  TypeOfNodifiEnumValuesAppLoanType,
} from '@nodifi/types';
import { kebabCase } from 'lodash';
import { MouseEvent, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { AppLoanTypeNameMap, ApplicantTypeMap, IndustryEnumMap, IndustryNameMap } from '../../constants';
import { useBrokerHubContext } from '../../providers/BrokerHubProvider';
import { TypeOfApplicantType, TypeOfLoanType } from '../../types';
import { DataGroupFilterType } from '../Tables/DataGroup.component';

export const LoanTypeSelector = ({ ...rest }: DataGroupFilterType) => {
  const {
    parsedLenders,
    classification,
    industry,
    loanCategory,
    setIndustry,
    setLoanCategory,
    setApplicantType,
    setLoanType,
  } = useBrokerHubContext();

  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const navigate = useNavigate();
  const toggleOptionsOpen = Boolean(anchorEl);

  const isCommercialFinance = useMemo(() => !!classification, [classification]);
  const filteredNodifiBrokerBibleEnumsApplicationType = useMemo(
    () =>
      Object.values(NodifiBrokerBibleEnumsApplicationType).filter(
        (type) => type !== NodifiBrokerBibleEnumsApplicationType.CommercialLending
      ),
    []
  );

  const handleToggleOptions = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
  }, []);

  const handleCloseOptions = useCallback(() => {
    setAnchorEl(null);
  }, []);

  const handleSetLoanType = useCallback(
    (event: SelectChangeEvent) => {
      const type = event.target.value as TypeOfNodifiEnumValuesAppLoanType;

      if (!isCommercialFinance) {
        setLoanCategory(type);
        setApplicantType(ApplicantTypeMap[type]?.applicantType as TypeOfApplicantType);
        setLoanType(ApplicantTypeMap[type]?.loanType as TypeOfLoanType);
      } else {
        setIndustry(type as TypeOfNodifiBrokerBibleEnumsIndustry);
        navigate(`/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry/${kebabCase(type)}`, {
          replace: true,
        });
      }
    },
    [setLoanCategory, setApplicantType, setLoanType, setIndustry, navigate, isCommercialFinance]
  );

  return (
    <Stack direction="column" sx={{ width: '100%' }}>
      <Box>
        <FormControl sx={{ width: '100%' }}>
          <InputLabel id="loan-type-label">
            <Typography variant="caption">{!isCommercialFinance ? 'Loan Type' : 'Industry'}</Typography>
          </InputLabel>
          <Select
            id="loanTypeOption"
            labelId="loan-type-label"
            size="small"
            value={(!isCommercialFinance ? loanCategory : industry) as string}
            label="Loan Type"
            onChange={handleSetLoanType}
            sx={{ width: '100%' }}
          >
            {Object.values(
              !isCommercialFinance
                ? filteredNodifiBrokerBibleEnumsApplicationType
                : IndustryEnumMap[classification as TypeOfNodifiBrokerBibleEnumsCategory]
            ).map((type) => (
              <MenuItem key={type} value={type}>
                {!isCommercialFinance
                  ? AppLoanTypeNameMap[
                      type as Exclude<TypeOfNodifiBrokerBibleEnumsApplicationType, 'Commercial Lending'>
                    ]
                  : IndustryNameMap[type as TypeOfNodifiBrokerBibleEnumsIndustry]}
              </MenuItem>
            ))}
          </Select>
        </FormControl>
      </Box>
      <Stack direction="row" alignItems="center" justifyContent="space-between" sx={{ height: '47px', pt: 2 }}>
        <Box>
          <Typography variant="body1">{parsedLenders?.length} Lenders</Typography>
        </Box>
        <Box>
          {rest.hiddenItems && rest.hiddenItems.length > 0 && (
            <Button
              id="toggle-hidden"
              aria-controls={toggleOptionsOpen ? 'resources-hidden-menu' : undefined}
              aria-haspopup="true"
              aria-expanded={toggleOptionsOpen ? 'true' : undefined}
              onClick={handleToggleOptions}
              color="error"
              variant="contained"
              size="small"
            >
              {rest.hiddenItems.length} Hidden
            </Button>
          )}
          <Menu
            id="resources-hidden-menu"
            anchorEl={anchorEl}
            open={toggleOptionsOpen}
            onClose={handleCloseOptions}
            MenuListProps={{ 'aria-labelledby': 'toggle-hidden' }}
          >
            {rest.hiddenItems?.map((item) => (
              <MenuItem key={item.name} onClick={() => rest.updatedCallback(item)}>
                {item.name}
              </MenuItem>
            ))}
          </Menu>
        </Box>
      </Stack>
    </Stack>
  );
};
