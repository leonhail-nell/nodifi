import { createId } from '@nodifi/utils';
import { formatAbnAcn } from './formatAbnAcn';

export type ParsedAbrResult = {
  id: string;
  name: string;
  abn: string;
  type: string;
  status: string;
  state: string;
  postcode: string;
};

export const parseAbrResults = (
  results?: (App.Nodifi.Abr.Data.SearchResult | App.Nodifi.Abr.Data.BusinessEntity)[]
) => {
  return results?.map((result) => {
    const { name, type } = getNameValue(result);
    const abn = result.ABN.at(0)?.identifierValue ?? '';
    const status =
      'entityStatus' in result
        ? (result.entityStatus.at(0)?.entityStatusCode ?? '')
        : isIdentifierSummary(result.ABN.at(0))
          ? result?.ABN?.at(0)?.identifierStatus
          : '';
    const state = result.mainBusinessPhysicalAddress.at(0)?.stateCode ?? '';
    const postcode = result.mainBusinessPhysicalAddress.at(0)?.postcode ?? '';

    return {
      id: createId(),
      name: name,
      abn: formatAbnAcn(abn),
      type: type,
      status: status,
      state: state,
      postcode: postcode,
    };
  });
};

const getNameValue = (result: App.Nodifi.Abr.Data.SearchResult | App.Nodifi.Abr.Data.BusinessEntity) => {
  const mainTradingName = result?.mainTradingName.at(0)?.organisationName;
  const otherTradingName = result?.otherTradingName.at(0)?.organisationName;
  const mainName = result?.mainName.at(0)?.organisationName;
  const businessName = result?.businessName.at(0)?.organisationName;
  const legalName = result?.legalName.at(0)?.fullName;

  const name = mainName || businessName || mainTradingName || otherTradingName || legalName;

  return { name: name ?? '', type: getNameType(mainName, businessName, mainTradingName) };
};

const getNameType = (mainName?: string | null, businessName?: string | null, mainTradingName?: string | null) => {
  if (mainName) {
    return 'Entity Name';
  } else if (businessName) {
    return 'Business Name (Historical)';
  } else if (mainTradingName) {
    return 'Trading Name';
  } else {
    return 'Other Name';
  }
};

const isIdentifierSummary = (
  abn: App.Nodifi.Abr.Data.Identifier | App.Nodifi.Abr.Data.IdentifierSummary | undefined
): abn is App.Nodifi.Abr.Data.IdentifierSummary => {
  return abn !== undefined && 'identifierStatus' in abn;
};
