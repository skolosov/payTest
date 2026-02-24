<?php

namespace App\Application\Balance\Action;

use App\Domain\Balance\Entities\BalanceDTO;
use App\Domain\Balance\Entities\BalanceResult;
use App\Domain\Balance\Services\BalanceService;
use App\Domain\Balance\Services\BalanceValidationService;
use Exception;
use Illuminate\Support\Facades\DB;

final readonly class DebitBalanceAction
{
    public function __construct(
        private BalanceService $debitService,
        private BalanceValidationService $validationService,
    ) {
    }

    /**
     * @throws Exception
     */
    public function execute(BalanceDTO $dto): BalanceResult
    {
        DB::beginTransaction();
        try {
            $this->validationService->validate($dto);

            return $this->debitService->debit($dto);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        } finally {
            DB::commit();
        }
    }
}

