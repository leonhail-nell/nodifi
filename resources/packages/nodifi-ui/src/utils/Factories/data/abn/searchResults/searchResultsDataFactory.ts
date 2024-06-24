import {
  IdentifierSummaryDataFactory,
  SimpleAddressDataFactory,
  SimpleIndividualNameDataFactory,
  SimpleOrganisationNameDataFactory,
} from '@/utils/Factories';
import { Factory as BaseFactory } from '@/utils/Factories/factory';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.SearchResult> {
  protected override definition() {
    return {
      ABN: IdentifierSummaryDataFactory.createMany(1),
      legalName: SimpleIndividualNameDataFactory.createMany(1),
      mainName: SimpleOrganisationNameDataFactory.createMany(0),
      mainTradingName: SimpleOrganisationNameDataFactory.createMany(0),
      otherTradingName: SimpleOrganisationNameDataFactory.createMany(0),
      PBIEName: SimpleOrganisationNameDataFactory.createMany(0),
      AWEFName: SimpleOrganisationNameDataFactory.createMany(0),
      businessName: SimpleOrganisationNameDataFactory.createMany(0),
      dgrFundName: SimpleOrganisationNameDataFactory.createMany(0),
      mainBusinessPhysicalAddress: SimpleAddressDataFactory.createMany(1),
    };
  }
}

export const SearchResultsDataFactory = new Factory();
