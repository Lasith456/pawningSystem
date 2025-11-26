<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Package;
use App\Models\GoldKarat;
use App\Models\ServiceCharge;
use App\Models\GoldItem;
use App\Models\PawnTicket;
use Carbon\Carbon;

class PawnTicketForm extends Component
{
    // Form fields
    public $customer_id, $customer_search = "";
    public $customerList = [];

    public $package_id, $packages = [];
    public $service_charge_id, $service_charges = [];
    public $karat_id, $karats = [];

    public $gold_name, $weight, $damage, $market_value, $net_value;

    public $loan_amount, $start_date, $due_date;

    // Modal flags
    public $showCustomerModal = false;
    public $showPackageModal = false;

    public function mount()
    {
        $this->packages = Package::where('status', 1)->get();
        $this->karats = GoldKarat::where('active', 1)->get();
        $this->service_charges = ServiceCharge::where('active', 1)->get();
        $this->start_date = now()->toDateString();
    }

    // -----------------------------
    // LIVE SEARCH CUSTOMERS
    // -----------------------------
    public function updatedCustomerSearch()
    {
        $term = $this->customer_search;

        if (strlen($term) < 2) {
            $this->customerList = [];
            return;
        }

        $this->customerList = Customer::where('nic', 'like', "%$term%")
            ->orWhere('name', 'like', "%$term%")
            ->limit(7)
            ->get();
    }

    public function selectCustomer($id)
    {
        $this->customer_id = $id;
        $customer = Customer::find($id);
        $this->customer_search = $customer->name . " (" . $customer->nic . ")";
        $this->customerList = [];
    }

    // -----------------------------
    // GOLD VALUE CALCULATION
    // -----------------------------
    public function updatedWeight()
    {
        $this->calculateGoldValues();
    }

    public function updatedKaratId()
    {
        $this->calculateGoldValues();
    }

    public function updatedDamage()
    {
        $this->calculateGoldValues();
    }

    public function calculateGoldValues()
    {
        if (!$this->karat_id || !$this->weight) return;

        $karat = GoldKarat::find($this->karat_id);
        $this->market_value = $this->weight * $karat->price_per_gram;
        $this->net_value = $this->market_value - ($this->damage ?? 0);

        if ($this->net_value < 0) $this->net_value = 0;
    }

    // -----------------------------
    // SET PACKAGE → AUTO DUE DATE
    // -----------------------------
    public function updatedPackageId()
    {
        if (!$this->package_id) return;

        $package = Package::find($this->package_id);
        $this->due_date = Carbon::parse($this->start_date)->addMonths($package->months)->toDateString();
    }

    // -----------------------------
    // SUBMIT FORM
    // -----------------------------
    public function submit()
    {
        $this->validate([
            'customer_id'   => 'required|exists:customers,id',
            'package_id'    => 'required',
            'karat_id'      => 'required',
            'gold_name'     => 'required',
            'weight'        => 'required|numeric|min:0.1',
            'loan_amount'   => 'required|numeric|min:1',
            'start_date'    => 'required|date',
        ]);

        // FIRST: Create gold item
        $goldItem = GoldItem::create([
            'name' => $this->gold_name,
            'gold_karat_id' => $this->karat_id,
            'weight_grams' => $this->weight,
            'market_value' => $this->market_value,
            'damage_amount' => $this->damage ?? 0,
            'net_value' => $this->net_value,
        ]);

        // Ticket number auto
        $nextId = (PawnTicket::max('id') ?? 0) + 1;
        $ticketNo = "PT-" . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        // Create ticket
        $ticket = PawnTicket::create([
            'ticket_no' => $ticketNo,
            'customer_id' => $this->customer_id,
            'package_id' => $this->package_id,
            'gold_item_id' => $goldItem->id,
            'service_charge_id' => $this->service_charge_id ?? null,
            'loan_amount' => $this->loan_amount,
            'service_charge_amount' => 0, // auto calculated in model
            'start_date' => $this->start_date,
            'due_date' => $this->due_date,
            'interest_rate' => Package::find($this->package_id)->percentage,
        ]);

        return redirect()->route('pawn_tickets.show', $ticket->id)
            ->with('success', 'Pawn Ticket Created Successfully');
    }

    public function render()
    {
        return view('livewire.pawn-ticket-form');
    }
}
